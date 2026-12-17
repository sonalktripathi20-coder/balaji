<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<?php if ($partner): ?>
<div class="erp-card p-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
        <div class="small text-muted">Verified Channel Partner Profile &middot; <?= esc($partner['city'] ?: 'Mumbai') ?></div>
        <h5 class="fw-bold mb-0"><?= esc($partner['company_name']) ?> <span class="badge bg-navy ms-1"><?= esc($partner['partner_code']) ?></span></h5>
        <div class="small text-muted mt-1">
            Contact: <strong><?= esc($partner['contact_name']) ?></strong> (<?= esc($partner['mobile']) ?>) &middot;
            Referral Code: <code class="fw-bold"><?= esc($partner['referral_code']) ?></code> &middot;
            PAN: <strong><?= esc($partner['pan_number'] ?: '-') ?></strong> &middot;
            KYC: <?= status_badge($partner['kyc_status']) ?>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2" id="submit-inquiry">
        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#cpKycModal"><i class="bi bi-file-earmark-arrow-up me-1"></i>Upload KYC</button>
        <button class="btn btn-sm btn-navy" data-bs-toggle="modal" data-bs-target="#cpLeadModal"><i class="bi bi-plus-lg me-1"></i>Submit Customer Inquiry</button>
    </div>
</div>
<?php endif; ?>

<div class="row g-3 mb-3">
    <div class="col-6 col-md-2"><?= view('components/kpi_card', ['label' => 'Submitted Leads', 'value' => count($referrals), 'icon' => 'bi-share', 'color' => 'primary']) ?></div>
    <div class="col-6 col-md-2"><?= view('components/kpi_card', ['label' => 'Active Leads', 'value' => $activeLeadsCount, 'icon' => 'bi-funnel', 'color' => 'info']) ?></div>
    <div class="col-6 col-md-2"><?= view('components/kpi_card', ['label' => 'Successful Deals', 'value' => $successfulDeals, 'icon' => 'bi-trophy', 'color' => 'success']) ?></div>
    <div class="col-6 col-md-2"><?= view('components/kpi_card', ['label' => 'Unsuccessful', 'value' => $lostDeals, 'icon' => 'bi-x-circle', 'color' => 'danger']) ?></div>
    <div class="col-6 col-md-2"><?= view('components/kpi_card', ['label' => 'Paid Commission', 'value' => format_inr_short($paidTotal), 'icon' => 'bi-wallet2', 'color' => 'success']) ?></div>
    <div class="col-6 col-md-2"><?= view('components/kpi_card', ['label' => 'Pending Comm.', 'value' => format_inr_short($pendingTotal), 'icon' => 'bi-hourglass-split', 'color' => 'warning']) ?></div>
</div>

<!-- Submitted Inquiries & Associated Deals -->
<div class="row g-3 mb-3">
    <div class="col-lg-6" id="inquiries">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2"><i class="bi bi-funnel text-primary me-1"></i>My Submitted Inquiries &amp; Active Leads</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Lead</th><th>Prospect</th><th>Property</th><th>Stage</th><th>Status</th></tr></thead>
                <tbody>
                <?php if (empty($referrals)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-3">No referrals submitted yet.</td></tr>
                <?php else: foreach ($referrals as $r): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($r['lead_code'] ?? '-') ?></td>
                        <td><?= esc($r['customer_name'] ?? '-') ?><div class="small text-muted"><?= esc($r['mobile'] ?? '') ?></div></td>
                        <td class="small"><?= esc($r['property_code'] ?? '-') ?></td>
                        <td class="small"><?= esc($r['stage_name'] ?? 'New Inquiry') ?></td>
                        <td><?= status_badge($r['status']) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-lg-6" id="deals">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2"><i class="bi bi-briefcase text-info me-1"></i>My Deals &amp; Stage Tracking</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Deal</th><th>Customer</th><th>Property</th><th>Amount</th><th>Stage</th></tr></thead>
                <tbody>
                <?php if (empty($deals)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-3">No linked deals yet.</td></tr>
                <?php else: foreach ($deals as $dl): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($dl['deal_code']) ?></td>
                        <td class="small"><?= esc($dl['customer_name']) ?></td>
                        <td class="small"><?= esc($dl['property_code']) ?></td>
                        <td class="small"><?= format_inr_short($dl['deal_amount']) ?></td>
                        <td><?= status_badge($dl['stage']) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- My Customers & Associated Properties -->
<div class="row g-3 mb-3">
    <div class="col-lg-6" id="my-customers">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2"><i class="bi bi-people text-primary me-1"></i>My Customers (Deal-Linked Only)</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Code</th><th>Customer Name</th><th>Contact</th><th>City</th><th>KYC</th></tr></thead>
                <tbody>
                <?php if (empty($myCustomers)): ?><tr><td colspan="5" class="text-center text-muted py-2">No linked deal customers yet.</td></tr>
                <?php else: foreach ($myCustomers as $mc): ?>
                    <tr>
                        <td class="small fw-semibold"><?= esc($mc['customer_code']) ?></td>
                        <td class="small"><?= esc($mc['full_name']) ?></td>
                        <td class="small"><?= esc($mc['mobile']) ?></td>
                        <td class="small"><?= esc($mc['city'] ?? '-') ?></td>
                        <td><?= status_badge($mc['kyc_status']) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-lg-6" id="associated-properties">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2"><i class="bi bi-building text-success me-1"></i>My Associated Properties</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Code</th><th>Property</th><th>Location</th><th>Pricing</th><th>Status</th></tr></thead>
                <tbody>
                <?php if (empty($associatedProps)): ?><tr><td colspan="5" class="text-center text-muted py-2">No associated properties yet.</td></tr>
                <?php else: foreach ($associatedProps as $ap): ?>
                    <tr>
                        <td class="small fw-semibold"><?= esc($ap['property_code']) ?></td>
                        <td class="small"><?= esc(mb_strimwidth($ap['title'], 0, 28, '...')) ?></td>
                        <td class="small"><?= esc($ap['location_name'] ?? '-') ?></td>
                        <td class="small"><?= (float)$ap['expected_sale_price'] > 0 ? format_inr_short($ap['expected_sale_price']) : format_inr($ap['expected_rent']) . '/mo' ?></td>
                        <td><?= status_badge($ap['status']) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Commission Ledger -->
<div class="erp-card p-3 mb-3" id="commissions">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="fw-bold mb-0"><i class="bi bi-wallet2 text-success me-1"></i>Commission Ledger &amp; Transaction History</h6>
        <small class="text-muted">Rules configured by Super Admin &middot; Duplicate-safe</small>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead><tr><th>Code</th><th>Deal / Property</th><th>Rate</th><th>Gross</th><th>TDS</th><th>Net Payable</th><th>Approval</th><th>Payout</th><th class="text-end">Statement</th></tr></thead>
            <tbody>
            <?php if (empty($commissions)): ?>
                <tr><td colspan="9" class="text-center text-muted py-3">No commission records yet.</td></tr>
            <?php else: foreach ($commissions as $cm): ?>
                <tr>
                    <td class="fw-semibold"><?= esc($cm['commission_code']) ?></td>
                    <td class="small"><?= esc($cm['deal_code'] . ' (' . $cm['property_code'] . ')') ?></td>
                    <td class="small"><?= esc($cm['commission_percent']) ?>%</td>
                    <td><?= format_inr($cm['commission_amount']) ?></td>
                    <td class="small text-muted"><?= format_inr($cm['tds_amount']) ?></td>
                    <td class="fw-semibold"><?= format_inr($cm['net_payable']) ?></td>
                    <td><?= status_badge($cm['approval_status']) ?></td>
                    <td><?= status_badge($cm['payout_status']) ?><?= $cm['payment_reference'] ? '<div class="small text-muted">' . esc($cm['payment_reference']) . '</div>' : '' ?></td>
                    <td class="text-end"><a href="<?= base_url('partner/commission-pdf/' . $cm['id']) ?>" class="btn btn-xs btn-outline-primary py-0 px-2 small"><i class="bi bi-file-pdf"></i> PDF</a></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- KYC, Rules & Notifications -->
<div class="row g-3">
    <div class="col-lg-4" id="kyc">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2"><i class="bi bi-file-earmark-check text-info me-1"></i>KYC &amp; Documents</h6>
            <?php if (empty($kycDocs)): ?><div class="text-muted small">No KYC docs uploaded yet.</div>
            <?php else: foreach ($kycDocs as $kd): ?>
                <div class="d-flex justify-content-between align-items-center border-bottom py-1 small">
                    <a href="<?= base_url($kd['file_path']) ?>" target="_blank"><?= esc($kd['doc_type_name'] ?? $kd['file_name']) ?></a>
                    <?= status_badge($kd['verification_status']) ?>
                </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2">Active Commission Rules</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Rule</th><th>Type</th><th>Rate</th></tr></thead>
                <tbody>
                <?php foreach ($commRules as $cr): ?>
                    <tr>
                        <td class="small fw-semibold"><?= esc($cr['name']) ?></td>
                        <td class="small"><?= esc($cr['deal_type']) ?></td>
                        <td class="small"><?= $cr['calc_type'] === 'percentage' ? esc($cr['rate_or_amount']) . '%' : format_inr($cr['rate_or_amount']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-4" id="notifications">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2"><i class="bi bi-bell text-primary me-1"></i>Notifications</h6>
            <?php if (empty($notifications)): ?><div class="text-muted small">No notifications yet.</div>
            <?php else: foreach ($notifications as $n): ?>
                <div class="border-bottom py-1 small">
                    <strong><?= esc($n['title']) ?></strong>
                    <div class="text-muted"><?= esc($n['message']) ?></div>
                </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</div>

<!-- Submit Inquiry Modal -->
<div class="modal fade" id="cpLeadModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="cpLeadForm" action="api/leads/save">
            <div class="modal-header"><h6 class="modal-title fw-bold">Submit Customer Inquiry</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="lead_source_id" value="7">
                <div class="mb-2"><label class="form-label small fw-semibold">Customer Name *</label><input type="text" name="customer_name" class="form-control form-control-sm" required></div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Mobile *</label><input type="text" name="mobile" class="form-control form-control-sm" required></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Email</label><input type="email" name="email" class="form-control form-control-sm"></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Service</label><select name="service_type_id" class="form-select form-select-sm"><?php foreach ($serviceTypes as $st): ?><option value="<?= (int)$st['id'] ?>"><?= esc($st['name']) ?></option><?php endforeach; ?></select></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Interested Property</label><select name="preferred_property_id" class="form-select form-select-sm"><option value="">-- Any --</option><?php foreach ($properties as $p): ?><option value="<?= (int)$p['id'] ?>"><?= esc($p['property_code'] . ' - ' . $p['title']) ?></option><?php endforeach; ?></select></div>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Requirement Notes</label><textarea name="remarks" class="form-control form-control-sm" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Submit Inquiry</button></div>
        </form>
    </div>
</div>

<!-- Partner KYC Upload Modal -->
<div class="modal fade" id="cpKycModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="cpKycForm" action="api/partners/kyc-upload" enctype="multipart/form-data">
            <div class="modal-header"><h6 class="modal-title fw-bold">Upload Partner KYC Document</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label small fw-semibold">Document Type</label><select name="document_type_id" class="form-select form-select-sm"><?php foreach ($docTypes as $dt): ?><option value="<?= (int)$dt['id'] ?>"><?= esc($dt['name']) ?></option><?php endforeach; ?></select></div>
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
    BalajiERP.bindAjaxForm('#cpLeadForm', () => location.reload());
    BalajiERP.bindAjaxForm('#cpKycForm', () => location.reload());
});
</script>
<?= $this->endSection() ?>
