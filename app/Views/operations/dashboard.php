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
    <span class="badge bg-navy-subtle text-dark border small">Maker-Checker &amp; Compliance Mode</span>
</div>

<?php if (! empty($expiringCompliance)): ?>
<div class="alert alert-warning border-warning-subtle py-2 px-3 mb-3 small">
    <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill text-warning me-1"></i>KYC &amp; Compliance Expiry Alerts</div>
    <?php foreach ($expiringCompliance as $ec): ?>
        <div><span class="badge bg-<?= esc($ec['badge']) ?> me-1"><?= esc($ec['label']) ?></span> <?= esc($ec['title']) ?> &middot; Due <?= esc($ec['date']) ?></div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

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
                    <thead><tr><th>Code</th><th>Customer</th><th>PAN / Exp.</th><th>Status</th><th class="text-end">Action</th></tr></thead>
                    <tbody>
                    <?php if (empty($kycQueue)): ?><tr><td colspan="5" class="text-center text-muted py-3">All customer KYCs verified.</td></tr>
                    <?php else: foreach ($kycQueue as $k): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($k['customer_code']) ?></td>
                            <td class="small"><?= esc($k['full_name']) ?><?= ! empty($k['latest_rejection_reason']) && $k['kyc_status'] === 'Rejected' ? '<div class="text-danger small">' . esc($k['latest_rejection_reason']) . '</div>' : '' ?></td>
                            <td class="small"><?= esc($k['pan_number'] ?: '-') ?><?= ! empty($k['latest_doc_expiry']) ? '<div class="text-muted">Exp: ' . esc($k['latest_doc_expiry']) . '</div>' : '' ?></td>
                            <td><?= status_badge($k['kyc_status']) ?></td>
                            <td class="text-end text-nowrap">
                                <?php if (! empty($k['latest_doc_path'])): ?>
                                    <button class="btn btn-xs btn-outline-secondary py-0 px-2 small" onclick="previewDoc('<?= esc(base_url($k['latest_doc_path'])) ?>', 'Customer KYC: <?= esc($k['full_name']) ?>')"><i class="bi bi-eye"></i></button>
                                <?php endif; ?>
                                <button class="btn btn-xs btn-outline-primary py-0 px-2 small" onclick="openKycUploadModal('api/customers/<?= (int) $k['id'] ?>/kyc-upload', 'Resubmit / Upload Customer KYC — <?= esc($k['full_name']) ?>')"><i class="bi bi-upload"></i></button>
                                <button class="btn btn-xs btn-outline-success py-0 px-2 small" onclick="verifyWithRemarks('api/customers/<?= (int) $k['id'] ?>/kyc-verify', 'kyc_status', 'Verified')">Verify</button>
                                <button class="btn btn-xs btn-outline-danger py-0 px-2 small" onclick="verifyWithRemarks('api/customers/<?= (int) $k['id'] ?>/kyc-verify', 'kyc_status', 'Rejected')">Reject</button>
                                <button class="btn btn-xs btn-outline-dark py-0 px-2 small" onclick="openOpsAudit('customer', <?= (int) $k['id'] ?>, '<?= esc($k['customer_code']) ?>')">Audit</button>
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
            <div class="table-responsive">
                <table class="table table-sm mb-2">
                    <thead><tr><th>Partner</th><th>PAN / Exp.</th><th>KYC</th><th class="text-end">Verify</th></tr></thead>
                    <tbody>
                    <?php foreach ($partnerKycQueue as $pk): ?>
                        <tr>
                            <td class="small fw-semibold"><?= esc($pk['company_name']) ?></td>
                            <td class="small"><?= esc($pk['pan_number'] ?: '-') ?><?= ! empty($pk['latest_doc_expiry']) ? ' &middot; ' . esc($pk['latest_doc_expiry']) : '' ?></td>
                            <td><?= status_badge($pk['kyc_status']) ?></td>
                            <td class="text-end text-nowrap">
                                <?php if (! empty($pk['latest_doc_path'])): ?>
                                    <button class="btn btn-xs btn-outline-secondary py-0 px-2 small" onclick="previewDoc('<?= esc(base_url($pk['latest_doc_path'])) ?>', 'Partner KYC: <?= esc($pk['company_name']) ?>')"><i class="bi bi-eye"></i></button>
                                <?php endif; ?>
                                <button class="btn btn-xs btn-outline-success py-0 px-2 small" onclick="verifyWithRemarks('api/operations/verify-partner-kyc/<?= (int) $pk['id'] ?>', 'kyc_status', 'Verified')">Verify</button>
                                <button class="btn btn-xs btn-outline-danger py-0 px-2 small" onclick="verifyWithRemarks('api/operations/verify-partner-kyc/<?= (int) $pk['id'] ?>', 'kyc_status', 'Rejected')">Reject</button>
                                <button class="btn btn-xs btn-outline-dark py-0 px-2 small" onclick="openOpsAudit('channel_partner', <?= (int) $pk['id'] ?>, '<?= esc($pk['partner_code']) ?>')">Audit</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <h6 class="small fw-bold text-muted mt-3 mb-1">Staff KYC Verification</h6>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Staff</th><th>Code</th><th>KYC</th><th class="text-end">Action</th></tr></thead>
                    <tbody>
                    <?php foreach ($staffKycQueue as $sk): ?>
                        <tr>
                            <td class="small"><?= esc($sk['full_name']) ?></td>
                            <td class="small"><?= esc($sk['staff_code']) ?></td>
                            <td><?= status_badge($sk['kyc_status'] ?? 'Pending') ?></td>
                            <td class="text-end text-nowrap">
                                <?php if (! empty($sk['latest_doc_path'])): ?>
                                    <button class="btn btn-xs btn-outline-secondary py-0 px-2 small" onclick="previewDoc('<?= esc(base_url($sk['latest_doc_path'])) ?>', 'Staff KYC: <?= esc($sk['full_name']) ?>')"><i class="bi bi-eye"></i></button>
                                <?php endif; ?>
                                <button class="btn btn-xs btn-outline-primary py-0 px-2 small" onclick="openKycUploadModal('api/operations/staff-kyc-upload/<?= (int) $sk['id'] ?>', 'Upload Staff KYC — <?= esc($sk['full_name']) ?>')"><i class="bi bi-upload"></i></button>
                                <button class="btn btn-xs btn-outline-success py-0 px-2 small" onclick="verifyWithRemarks('api/operations/verify-staff-kyc/<?= (int) $sk['id'] ?>', 'kyc_status', 'Verified')">Verify</button>
                                <button class="btn btn-xs btn-outline-danger py-0 px-2 small" onclick="verifyWithRemarks('api/operations/verify-staff-kyc/<?= (int) $sk['id'] ?>', 'kyc_status', 'Rejected')">Reject</button>
                                <button class="btn btn-xs btn-outline-dark py-0 px-2 small" onclick="openOpsAudit('staff_profile', <?= (int) $sk['id'] ?>, '<?= esc($sk['staff_code']) ?>')">Audit</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Property Operations & Billing Follow-up -->
<div class="row g-3 mb-3">
    <div class="col-lg-6" id="prop-status">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-toggles text-primary me-1"></i>Property Ownership &amp; Occupancy Status</h6>
                <a href="<?= base_url('properties') ?>" class="small text-decoration-none">Registry</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Property</th><th>Checklist &amp; Ownership</th><th>Status</th><th>Update / Audit</th></tr></thead>
                    <tbody>
                    <?php foreach ($properties as $pr): ?>
                        <tr>
                            <td class="small fw-semibold"><?= esc($pr['property_code']) ?><div class="text-muted fw-normal"><?= esc(mb_strimwidth($pr['title'], 0, 24, '...')) ?></div></td>
                            <td class="small">
                                <span class="badge bg-light text-dark border"><?= (int) $pr['verified_doc_count'] ?> Verified Doc(s)</span>
                                <div class="mt-1">
                                    <?php if (! empty($pr['ownership_verified'])): ?>
                                        <span class="badge bg-success-subtle text-dark">Ownership Verified</span>
                                    <?php else: ?>
                                        <button class="btn btn-xs btn-outline-success py-0 px-1 small" onclick="verifyOwnership(<?= (int) $pr['id'] ?>)">Verify Ownership</button>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td><?= status_badge($pr['status']) ?></td>
                            <td>
                                <div class="d-flex gap-1 align-items-center">
                                    <select class="form-select form-select-sm" style="width:120px;" onchange="updatePropStatus(<?= (int) $pr['id'] ?>, this.value)">
                                        <?php foreach (['Available','Reserved','Rented','Sold','Under Maintenance','Inactive'] as $st): ?>
                                            <option <?= $pr['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button class="btn btn-xs btn-outline-dark py-0 px-2 small" onclick="openOpsAudit('property', <?= (int) $pr['id'] ?>, '<?= esc($pr['property_code']) ?>')">Audit</button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="erp-card p-3 mb-3" id="prop-docs">
            <h6 class="fw-bold mb-2"><i class="bi bi-file-check text-success me-1"></i>Property Document Verification &amp; Versioning</h6>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Property</th><th>Document &amp; Ver.</th><th>Status</th><th class="text-end">Action</th></tr></thead>
                    <tbody>
                    <?php if (empty($propDocsQueue)): ?><tr><td colspan="4" class="text-center text-muted py-2">No property documents uploaded yet.</td></tr>
                    <?php else: foreach ($propDocsQueue as $pd): ?>
                        <tr>
                            <td class="small fw-semibold"><?= esc($pd['property_code']) ?></td>
                            <td class="small">
                                <a href="<?= base_url($pd['file_path']) ?>" target="_blank"><?= esc($pd['title']) ?></a>
                                <span class="badge bg-light text-dark border ms-1">v<?= (int) ($pd['version'] ?? 1) ?></span>
                                <?= ! empty($pd['checklist_category']) ? '<div class="text-muted">' . esc($pd['checklist_category']) . '</div>' : '' ?>
                            </td>
                            <td><?= status_badge($pd['status']) ?></td>
                            <td class="text-end text-nowrap">
                                <button class="btn btn-xs btn-outline-secondary py-0 px-2 small" onclick="previewDoc('<?= esc(base_url($pd['file_path'])) ?>', '<?= esc($pd['property_code'] . ' — ' . $pd['title']) ?>')"><i class="bi bi-eye"></i></button>
                                <button class="btn btn-xs btn-outline-success py-0 px-2 small" onclick="verifyWithRemarks('api/operations/verify-prop-doc/<?= (int) $pd['id'] ?>', 'status', 'Verified')">Verify</button>
                                <button class="btn btn-xs btn-outline-danger py-0 px-2 small" onclick="verifyWithRemarks('api/operations/verify-prop-doc/<?= (int) $pd['id'] ?>', 'status', 'Rejected')">Reject</button>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="erp-card p-3" id="possession">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-key text-primary me-1"></i>Possession &amp; Handover Tracking</h6>
                <div class="d-flex gap-2 align-items-center">
                    <a href="<?= base_url('invoices') ?>" class="small text-decoration-none">Unpaid Invoices (<?= count($invoices) ?>)</a>
                    <button class="btn btn-xs btn-navy py-0 px-2 small" data-bs-toggle="modal" data-bs-target="#possessionModal"><i class="bi bi-plus-lg"></i> Record Handover</button>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Form</th><th>Property &amp; Clearances</th><th>Handover</th><th>Status</th><th class="text-end">Action</th></tr></thead>
                    <tbody>
                    <?php if (empty($possessions)): ?><tr><td colspan="5" class="text-center text-muted py-2">No possession forms yet.</td></tr>
                    <?php else: foreach ($possessions as $pf): ?>
                        <tr>
                            <td class="small fw-semibold"><?= esc($pf['form_code']) ?></td>
                            <td class="small">
                                <div><?= esc($pf['property_code']) ?> &middot; <?= esc($pf['customer_name'] ?? '-') ?></div>
                                <div class="text-muted">Pay: <?= ! empty($pf['payment_clearance_verified']) ? 'OK' : 'Pending' ?> &middot; Agr: <?= ! empty($pf['agreement_verified']) ? 'OK' : 'Pending' ?> &middot; Insp: <?= ! empty($pf['inspection_clearance_verified']) ? 'OK' : 'Pending' ?></div>
                            </td>
                            <td class="small"><?= esc($pf['handover_date']) ?></td>
                            <td>
                                <?= status_badge($pf['status']) ?>
                                <?= ! empty($pf['approver_name']) ? '<div class="text-success small">Checked: ' . esc($pf['approver_name']) . '</div>' : '' ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="<?= base_url('operations/possession-pdf/' . $pf['id']) ?>" class="btn btn-xs btn-outline-primary py-0 px-2 small"><i class="bi bi-file-pdf"></i> Cert</a>
                                <?php if (empty($pf['approved_by'])): ?>
                                    <button class="btn btn-xs btn-outline-success py-0 px-2 small" onclick="approvePossession(<?= (int) $pf['id'] ?>)">Checker Approve</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Possession Handover Modal -->
<div class="modal fade" id="possessionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form class="modal-content" id="possessionForm" action="api/operations/possession-form">
            <div class="modal-header"><h6 class="modal-title fw-bold">Record Property Possession &amp; Handover</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="row g-2 mb-2">
                    <div class="col-md-4"><label class="form-label small fw-semibold">Property *</label><select name="property_id" class="form-select form-select-sm" required><?php foreach ($properties as $pr): ?><option value="<?= (int) $pr['id'] ?>"><?= esc($pr['property_code'] . ' - ' . mb_strimwidth($pr['title'], 0, 20, '...')) ?></option><?php endforeach; ?></select></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Customer</label><select name="customer_id" class="form-select form-select-sm"><option value="">-- Select --</option><?php foreach ($customers as $cu): ?><option value="<?= (int) $cu['id'] ?>"><?= esc($cu['full_name']) ?></option><?php endforeach; ?></select></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Handover Status</label><select name="status" class="form-select form-select-sm"><option value="Completed">Completed (Enforces All Clearances)</option><option value="Draft">Draft (Pending Clearances)</option></select></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Checklist</label><select name="checklist_id" class="form-select form-select-sm"><option value="">-- Standard --</option><?php foreach ($checklists as $cl): ?><option value="<?= (int) $cl['id'] ?>"><?= esc($cl['name']) ?></option><?php endforeach; ?></select></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Handover Date</label><input type="date" name="handover_date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>"></div>
                    <div class="col-md-2"><label class="form-label small fw-semibold">Keys Count</label><input type="number" name="keys_handed_over" class="form-control form-control-sm" value="2"></div>
                    <div class="col-md-2"><label class="form-label small fw-semibold">Access Cards</label><input type="number" name="access_cards_count" class="form-control form-control-sm" value="2"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Electric Meter Reading</label><input type="text" name="meter_reading_electric" class="form-control form-control-sm" placeholder="e.g. 1420 kWh"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Water Meter Reading</label><input type="text" name="meter_reading_water" class="form-control form-control-sm" placeholder="e.g. 210 KL"></div>
                </div>
                <div class="d-flex flex-wrap gap-3 mb-2 small">
                    <label class="form-check-label"><input type="checkbox" class="form-check-input" name="utility_docs_verified" value="1" checked> Utility Documentation Verified</label>
                    <label class="form-check-label"><input type="checkbox" class="form-check-input" name="signed_by_customer" value="1" checked> Customer Acknowledgement Obtained</label>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Customer Acknowledgement Notes</label><input type="text" name="customer_acknowledgement_notes" class="form-control form-control-sm" placeholder="Signed handover checklist & key confirmation"></div>
                <div class="mb-2"><label class="form-label small fw-semibold">Handover Remarks</label><textarea name="remarks" class="form-control form-control-sm" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Save Handover Form</button></div>
        </form>
    </div>
</div>

<!-- KYC Upload / Resubmission Modal -->
<div class="modal fade" id="opsKycUploadModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="opsKycUploadForm" enctype="multipart/form-data">
            <div class="modal-header"><h6 class="modal-title fw-bold" id="okuTitle">Upload KYC Document</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label small fw-semibold">Document Type</label><select name="document_type_id" class="form-select form-select-sm"><?php foreach ($docTypes as $dt): ?><option value="<?= (int) $dt['id'] ?>"><?= esc($dt['name']) ?></option><?php endforeach; ?></select></div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Document Number</label><input type="text" name="document_number" class="form-control form-control-sm"></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Expiry Date (Optional)</label><input type="date" name="expiry_date" class="form-control form-control-sm"></div>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">File (PDF/Image) *</label><input type="file" name="kyc_file" class="form-control form-control-sm" required></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Upload Document</button></div>
        </form>
    </div>
</div>

<!-- Document Preview Modal -->
<div class="modal fade" id="docPreviewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header"><h6 class="modal-title fw-bold" id="dpTitle">Document Preview</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body text-center" id="dpBody"></div>
            <div class="modal-footer"><a href="#" target="_blank" id="dpDownload" class="btn btn-sm btn-outline-primary">Open Full File</a></div>
        </div>
    </div>
</div>

<!-- Audit History Modal -->
<div class="modal fade" id="opsAuditModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header"><h6 class="modal-title fw-bold" id="oaTitle">Verification &amp; Audit History</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body small" id="oaBody">Loading audit trail...</div>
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
                <label class="form-label small fw-semibold" id="vrLabel">Verification Remarks</label>
                <textarea name="remarks" id="vrRemarks" class="form-control form-control-sm" rows="2" placeholder="Remarks / rejection reason..."></textarea>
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
    const remarksEl = document.getElementById('vrRemarks');
    remarksEl.value = '';
    remarksEl.required = (statusVal === 'Rejected');
    document.getElementById('vrLabel').textContent = statusVal === 'Rejected' ? 'Mandatory Rejection Reason *' : 'Verification Remarks (Optional)';
    document.getElementById('vrTitle').textContent = statusVal + ' Record';
    bootstrap.Modal.getOrCreateInstance('#verifyRemarksModal').show();
}
document.getElementById('verifyRemarksForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const st = document.getElementById('vrStatus').value;
    const rm = document.getElementById('vrRemarks').value.trim();
    if (st === 'Rejected' && !rm) {
        BalajiERP.toast('Rejection reason is mandatory.', 'danger');
        return;
    }
    const fd = new FormData();
    fd.append(document.getElementById('vrField').value, st);
    fd.append('remarks', rm);
    fd.append('rejection_reason', rm);
    try {
        const res = await BalajiERP.request(pendingVerifyEndpoint, { method: 'POST', body: fd });
        BalajiERP.toast(res.message);
        setTimeout(() => location.reload(), 500);
    } catch (err) { BalajiERP.toast(err.message, 'danger'); }
});

function openKycUploadModal(actionUrl, title) {
    const form = document.getElementById('opsKycUploadForm');
    form.reset();
    form.setAttribute('action', actionUrl);
    document.getElementById('okuTitle').textContent = title;
    bootstrap.Modal.getOrCreateInstance('#opsKycUploadModal').show();
}

function previewDoc(url, title) {
    document.getElementById('dpTitle').textContent = title;
    document.getElementById('dpDownload').href = url;
    const isPdf = url.toLowerCase().endsWith('.pdf');
    document.getElementById('dpBody').innerHTML = isPdf
        ? `<iframe src="${url}" style="width:100%;height:440px;border:0;"></iframe>`
        : `<img src="${url}" class="img-fluid rounded border" style="max-height:440px;" alt="Preview">`;
    bootstrap.Modal.getOrCreateInstance('#docPreviewModal').show();
}

async function openOpsAudit(entityType, entityId, label) {
    document.getElementById('oaTitle').textContent = `Audit & Document History — ${label}`;
    document.getElementById('oaBody').innerHTML = 'Loading...';
    bootstrap.Modal.getOrCreateInstance('#opsAuditModal').show();
    try {
        const res = await BalajiERP.request(`api/operations/audit-history/${entityType}/${entityId}`);
        const docs = res.data.documents || [];
        const logs = res.data.logs || [];
        let html = docs.length ? `<h6 class="fw-bold">Documents (${docs.length})</h6>` + docs.map(d => `<div class="border-bottom py-1"><strong>${BalajiERP.escapeHtml(d.file_name || d.title)}</strong> ${d.version ? `(v${d.version})` : ''} &middot; Status: <strong>${BalajiERP.escapeHtml(d.verification_status || d.status)}</strong> ${d.rejection_reason || d.verification_remarks ? '— ' + BalajiERP.escapeHtml(d.rejection_reason || d.verification_remarks) : ''}</div>`).join('') : '';
        html += `<h6 class="fw-bold mt-3">Immutable Audit Trail (${logs.length})</h6>`;
        html += logs.length ? logs.map(l => `<div class="border-bottom py-1"><span class="badge bg-light text-dark border">${BalajiERP.escapeHtml(l.action)}</span> <strong>${BalajiERP.escapeHtml(l.actor_name || 'System')}</strong> &middot; ${BalajiERP.escapeHtml(l.created_at)}<div class="text-muted">${BalajiERP.escapeHtml(l.description || '')}</div></div>`).join('') : '<div class="text-muted">No audit entries logged yet.</div>';
        document.getElementById('oaBody').innerHTML = html;
    } catch (e) {
        document.getElementById('oaBody').innerHTML = `<div class="text-danger">${e.message || 'Unable to load audit trail.'}</div>`;
    }
}

async function verifyOwnership(id) {
    if (!confirm('Verify property ownership and document checklist for this property?')) return;
    try {
        const res = await BalajiERP.request('api/operations/verify-ownership/' + id, { method: 'POST', body: new FormData() });
        BalajiERP.toast(res.message);
        setTimeout(() => location.reload(), 500);
    } catch (err) { BalajiERP.toast(err.message, 'danger'); }
}

async function approvePossession(id) {
    if (!confirm('Checker Approve this Property Handover Certificate?')) return;
    try {
        const res = await BalajiERP.request('api/operations/possession/' + id + '/approve', { method: 'POST', body: new FormData() });
        BalajiERP.toast(res.message);
        setTimeout(() => location.reload(), 500);
    } catch (err) { BalajiERP.toast(err.message, 'danger'); }
}

async function updatePropStatus(id, st) {
    const fd = new FormData(); fd.append('status', st);
    try {
        const res = await BalajiERP.request('api/operations/property-status/' + id, { method: 'POST', body: fd });
        BalajiERP.toast(res.message);
    } catch (err) {
        BalajiERP.toast(err.message, 'danger');
        setTimeout(() => location.reload(), 700);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    BalajiERP.bindAjaxForm('#possessionForm', () => location.reload());
    BalajiERP.bindAjaxForm('#opsKycUploadForm', () => location.reload());
});
</script>
<?= $this->endSection() ?>