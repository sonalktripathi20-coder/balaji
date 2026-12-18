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
            KYC: <?= status_badge($partner['kyc_status']) ?> &middot;
            Agreement: <strong><?= esc($partner['agreement_code'] ?? ('CPA-' . $partner['partner_code'])) ?></strong> <?= status_badge($partner['agreement_status'] ?? 'Pending') ?>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2" id="submit-inquiry">
        <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#cpAgreementModal"><i class="bi bi-file-earmark-text me-1"></i>Partner Agreement</button>
        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#cpKycModal"><i class="bi bi-file-earmark-arrow-up me-1"></i>Upload KYC</button>
        <button class="btn btn-sm btn-navy" data-bs-toggle="modal" data-bs-target="#cpLeadModal"><i class="bi bi-plus-lg me-1"></i>Submit Customer Inquiry</button>
    </div>
</div>
<?php endif; ?>

<?php if (! empty($kycAlerts)): ?>
<div class="alert alert-warning border-warning-subtle py-2 px-3 mb-3 small">
    <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill text-warning me-1"></i>Compliance &amp; Expiry Alerts</div>
    <?php foreach ($kycAlerts as $ka): ?>
        <div><span class="badge bg-<?= esc($ka['type']) ?> me-1"><?= esc($ka['title']) ?></span> <?= esc($ka['message']) ?></div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="row g-3 mb-3">
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Submitted Leads', 'value' => $totalLeads, 'icon' => 'bi-share', 'color' => 'primary']) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Active Leads', 'value' => $activeLeadsCount, 'icon' => 'bi-funnel', 'color' => 'info']) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Successful Deals', 'value' => $successfulDeals, 'icon' => 'bi-trophy', 'color' => 'success']) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Conversion Rate', 'value' => $conversionRate . '%', 'icon' => 'bi-graph-up-arrow', 'color' => 'primary']) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Total Comm. Earned', 'value' => format_inr_short($totalCommissionEarned), 'icon' => 'bi-cash-stack', 'color' => 'info']) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Paid Commission', 'value' => format_inr_short($paidTotal), 'icon' => 'bi-wallet2', 'color' => 'success']) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Pending Commission', 'value' => format_inr_short($pendingTotal), 'icon' => 'bi-hourglass-split', 'color' => 'warning']) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Lost / Reversed', 'value' => $lostDeals . ' (' . format_inr_short($reversedTotal) . ')', 'icon' => 'bi-x-circle', 'color' => 'danger']) ?></div>
</div>

<!-- Submitted Inquiries & Associated Deals -->
<div class="row g-3 mb-3">
    <div class="col-lg-6" id="inquiries">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-funnel text-primary me-1"></i>My Submitted Inquiries &amp; Active Leads</h6>
                <small class="text-muted">Ownership Protected</small>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Lead</th><th>Prospect</th><th>Property / Stage</th><th>Site Visit &amp; Follow-up</th><th class="text-end">History</th></tr></thead>
                    <tbody>
                    <?php if (empty($referrals)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-3">No referrals submitted yet.</td></tr>
                    <?php else: foreach ($referrals as $r): ?>
                        <tr>
                            <td class="fw-semibold">
                                <?= esc($r['lead_code'] ?? '-') ?>
                                <div class="mt-1"><?= status_badge($r['lead_status'] ?? $r['status']) ?></div>
                            </td>
                            <td>
                                <?= esc($r['customer_name'] ?? '-') ?>
                                <div class="small text-muted"><?= esc($r['mobile'] ?? '') ?></div>
                            </td>
                            <td class="small">
                                <div><?= esc($r['property_code'] ?? 'Any') ?></div>
                                <div class="text-muted"><?= esc($r['stage_name'] ?? 'New Inquiry') ?></div>
                            </td>
                            <td class="small">
                                <?php if (! empty($r['latest_visit_status'])): ?>
                                    <div>Visit: <?= status_badge($r['latest_visit_status']) ?> <span class="text-muted">(<?= (int) $r['visit_count'] ?>)</span></div>
                                <?php else: ?>
                                    <div class="text-muted">Visit: Not Scheduled</div>
                                <?php endif; ?>
                                <?php if (! empty($r['next_followup_at'])): ?>
                                    <div class="text-muted">Follow-up: <?= esc(date('d M, H:i', strtotime($r['next_followup_at']))) ?></div>
                                <?php else: ?>
                                    <div class="text-muted">Follow-ups logged: <?= (int) ($r['followup_count'] ?? 0) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <?php if (! empty($r['lead_id'])): ?>
                                    <button class="btn btn-xs btn-outline-primary py-0 px-2 small" onclick="openCpLeadHistory(<?= (int) $r['lead_id'] ?>)"><i class="bi bi-clock-history"></i> Log</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6" id="deals">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2"><i class="bi bi-briefcase text-info me-1"></i>My Deals &amp; Stage Tracking</h6>
            <div class="table-responsive">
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
                            <td>
                                <?= status_badge($dl['stage']) ?>
                                <?php if (! empty($dl['cancellation_reason'])): ?>
                                    <div class="small text-danger"><?= esc($dl['cancellation_reason']) ?></div>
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
                        <td class="small"><?= (float) $ap['expected_sale_price'] > 0 ? format_inr_short($ap['expected_sale_price']) : format_inr($ap['expected_rent']) . '/mo' ?></td>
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
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
        <h6 class="fw-bold mb-0"><i class="bi bi-wallet2 text-success me-1"></i>Commission Ledger, TDS Breakdown &amp; Payout Requests</h6>
        <small class="text-muted">TDS Rate: <?= esc($defaultTdsPercent) ?>% &middot; Unique UTR Payout Tracking &middot; <?= (int) $openDisputeCount ?> Open Dispute(s)</small>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead><tr><th>Code</th><th>Deal / Property</th><th>Rate &amp; Rule</th><th>Gross / TDS</th><th>Net Payable</th><th>Approval / Payout</th><th>Dispute</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            <?php if (empty($commissions)): ?>
                <tr><td colspan="8" class="text-center text-muted py-3">No commission records yet.</td></tr>
            <?php else: foreach ($commissions as $cm): ?>
                <?php
                    $isReversed = ! empty($cm['is_reversed']);
                    $disputeSt  = $cm['dispute_status'] ?? 'None';
                    $reqSt      = $cm['payout_request_status'] ?? 'None';
                    $cmPayload  = htmlspecialchars(json_encode([
                        'code'       => $cm['commission_code'],
                        'deal_code'  => $cm['deal_code'],
                        'property'   => $cm['property_code'] . ' - ' . $cm['property_title'],
                        'deal_amt'   => format_inr($cm['deal_amount']),
                        'rate'       => $cm['commission_percent'] . '%',
                        'gross'      => format_inr($cm['commission_amount']),
                        'tds_pct'    => $cm['tds_percent'] . '%',
                        'tds_amt'    => format_inr($cm['tds_amount']),
                        'net'        => format_inr($cm['net_payable']),
                        'rule_ver'   => 'v' . (int) ($cm['rule_version'] ?? 1),
                        'breakdown'  => $cm['calculation_breakdown'] ?? '',
                        'utr'        => $cm['payment_reference'] ?: 'Pending',
                        'reversed'   => $isReversed ? ($cm['reversal_reason'] ?: 'Reversed') : '',
                        'dispute'    => $disputeSt !== 'None' ? ($disputeSt . ': ' . ($cm['dispute_reason'] ?? '') . ($cm['dispute_resolution'] ? ' | Resolution: ' . $cm['dispute_resolution'] : '')) : 'None',
                    ]), ENT_QUOTES, 'UTF-8');
                ?>
                <tr class="<?= $isReversed ? 'table-secondary' : '' ?>">
                    <td class="fw-semibold"><?= esc($cm['commission_code']) ?></td>
                    <td class="small"><?= esc($cm['deal_code'] . ' (' . $cm['property_code'] . ')') ?></td>
                    <td class="small">
                        <?= esc($cm['commission_percent']) ?>%
                        <div class="text-muted">Rule v<?= (int) ($cm['rule_version'] ?? 1) ?></div>
                    </td>
                    <td class="small">
                        <div><?= format_inr($cm['commission_amount']) ?></div>
                        <div class="text-muted">TDS <?= esc($cm['tds_percent']) ?>%: -<?= format_inr($cm['tds_amount']) ?></div>
                    </td>
                    <td class="fw-semibold"><?= format_inr($cm['net_payable']) ?></td>
                    <td class="small">
                        <?php if ($isReversed): ?>
                            <span class="badge bg-dark">Reversed</span>
                            <div class="text-danger small"><?= esc($cm['reversal_reason'] ?? 'Cancelled deal') ?></div>
                        <?php else: ?>
                            <?= status_badge($cm['approval_status']) ?> <?= status_badge($cm['payout_status']) ?>
                            <?php if ($reqSt === 'Requested' && $cm['payout_status'] === 'Pending'): ?>
                                <div class="text-info small">Payout Requested</div>
                            <?php endif; ?>
                            <?php if (! empty($cm['payment_reference'])): ?>
                                <div class="text-muted small">UTR: <?= esc($cm['payment_reference']) ?></div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                    <td class="small">
                        <?php if ($disputeSt !== 'None'): ?>
                            <?= status_badge($disputeSt === 'Open' ? 'Warning' : ($disputeSt === 'Resolved' ? 'Verified' : 'Rejected')) ?>
                            <div class="text-muted"><?= esc(mb_strimwidth((string) $cm['dispute_reason'], 0, 28, '...')) ?></div>
                        <?php else: ?>
                            <span class="text-muted">None</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end text-nowrap">
                        <button class="btn btn-xs btn-outline-secondary py-0 px-2 small" data-cm='<?= $cmPayload ?>' onclick="openCommBreakdown(this)"><i class="bi bi-calculator"></i> Breakdown</button>
                        <a href="<?= base_url('partner/commission-pdf/' . $cm['id']) ?>" class="btn btn-xs btn-outline-primary py-0 px-2 small"><i class="bi bi-file-pdf"></i> PDF</a>
                        <?php if (! $isReversed && $cm['approval_status'] === 'Approved' && $cm['payout_status'] === 'Pending' && $reqSt !== 'Requested' && $disputeSt !== 'Open'): ?>
                            <button class="btn btn-xs btn-outline-success py-0 px-2 small" onclick="requestCpPayout(<?= (int) $cm['id'] ?>)">Request Payout</button>
                        <?php endif; ?>
                        <?php if (! $isReversed && $disputeSt !== 'Open'): ?>
                            <button class="btn btn-xs btn-outline-warning py-0 px-2 small" onclick="openCpDispute(<?= (int) $cm['id'] ?>, '<?= esc($cm['commission_code']) ?>')">Dispute</button>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Monthly Partner Performance Report -->
<div class="erp-card p-3 mb-3" id="performance-report">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="fw-bold mb-0"><i class="bi bi-bar-chart-line text-primary me-1"></i>Monthly Performance Report (Last 6 Months)</h6>
        <small class="text-muted">Live MySQL leads, conversions &amp; commissions</small>
    </div>
    <div class="row g-3 align-items-center">
        <div class="col-lg-7">
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Month</th><th>Submitted Leads</th><th>Conversions</th><th>Conv. %</th><th>Earned (Net)</th><th>Paid Out</th></tr></thead>
                    <tbody>
                    <?php foreach ($monthlyPerformance as $mp): ?>
                        <?php $mConv = $mp['leads'] > 0 ? round(($mp['conversions'] / $mp['leads']) * 100, 1) : 0; ?>
                        <tr>
                            <td class="small fw-semibold"><?= esc($mp['month']) ?></td>
                            <td class="small"><?= (int) $mp['leads'] ?></td>
                            <td class="small"><?= (int) $mp['conversions'] ?></td>
                            <td class="small"><?= $mConv ?>%</td>
                            <td class="small"><?= format_inr($mp['earned']) ?></td>
                            <td class="small text-success fw-semibold"><?= format_inr($mp['paid']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-lg-5">
            <div style="height:190px;"><canvas id="cpPerfChart"></canvas></div>
        </div>
    </div>
</div>

<!-- KYC, Agreement & Rules, Notifications -->
<div class="row g-3">
    <div class="col-lg-4" id="kyc">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-file-earmark-check text-info me-1"></i>KYC &amp; Compliance</h6>
                <button class="btn btn-xs btn-outline-primary py-0 px-2 small" data-bs-toggle="modal" data-bs-target="#cpKycModal">+ Upload</button>
            </div>
            <?php if (empty($kycDocs)): ?><div class="text-muted small">No KYC docs uploaded yet.</div>
            <?php else: foreach ($kycDocs as $kd): ?>
                <div class="border-bottom py-2 small">
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="<?= base_url($kd['file_path']) ?>" target="_blank" class="fw-semibold"><?= esc($kd['doc_type_name'] ?? $kd['file_name']) ?></a>
                        <?= status_badge($kd['verification_status']) ?>
                    </div>
                    <?php if (! empty($kd['document_number']) || ! empty($kd['expiry_date'])): ?>
                        <div class="text-muted">No: <?= esc($kd['document_number'] ?: '-') ?> <?= ! empty($kd['expiry_date']) ? '&middot; Exp: ' . esc($kd['expiry_date']) : '' ?></div>
                    <?php endif; ?>
                    <?php if ($kd['verification_status'] === 'Rejected' && ! empty($kd['rejection_reason'])): ?>
                        <div class="text-danger mt-1"><i class="bi bi-x-circle me-1"></i>Reason: <?= esc($kd['rejection_reason']) ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2">Partner Agreement &amp; Active Rules</h6>
            <?php if ($partner): ?>
                <div class="p-2 rounded bg-light border mb-2 small">
                    <div class="d-flex justify-content-between align-items-center">
                        <strong><?= esc($partner['agreement_code'] ?? ('CPA-' . $partner['partner_code'])) ?></strong>
                        <?= status_badge($partner['agreement_status'] ?? 'Pending') ?>
                    </div>
                    <div class="text-muted mt-1">Term: <?= esc($partner['agreement_start_date'] ?: '-') ?> to <?= esc($partner['agreement_expiry_date'] ?: '-') ?></div>
                    <div class="mt-1 d-flex gap-2">
                        <?php if (! empty($partner['agreement_file_path'])): ?>
                            <a href="<?= base_url($partner['agreement_file_path']) ?>" target="_blank" class="btn btn-xs btn-outline-primary py-0 px-2 small">View File</a>
                        <?php endif; ?>
                        <button class="btn btn-xs btn-outline-secondary py-0 px-2 small" data-bs-toggle="modal" data-bs-target="#cpAgreementModal">Upload / Renew</button>
                    </div>
                </div>
            <?php endif; ?>
            <table class="table table-sm mb-0">
                <thead><tr><th>Rule</th><th>Type</th><th>Rate</th><th>Ver</th></tr></thead>
                <tbody>
                <?php foreach ($commRules as $cr): ?>
                    <tr>
                        <td class="small fw-semibold"><?= esc($cr['name']) ?></td>
                        <td class="small"><?= esc($cr['deal_type']) ?></td>
                        <td class="small"><?= $cr['calc_type'] === 'percentage' ? esc($cr['rate_or_amount']) . '%' : format_inr($cr['rate_or_amount']) ?></td>
                        <td class="small text-muted">v<?= (int) ($cr['version'] ?? 1) ?></td>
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
        <form class="modal-content" id="cpLeadForm" action="api/partners/submit-lead">
            <div class="modal-header"><h6 class="modal-title fw-bold">Submit Customer Inquiry</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="lead_source_id" value="7">
                <div id="cpDupWarning" class="alert alert-warning py-2 px-3 small d-none"></div>
                <div class="mb-2"><label class="form-label small fw-semibold">Customer Name *</label><input type="text" name="customer_name" class="form-control form-control-sm" required></div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Mobile *</label><input type="text" name="mobile" id="cpLeadMobile" class="form-control form-control-sm" required></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Email</label><input type="email" name="email" id="cpLeadEmail" class="form-control form-control-sm"></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Service</label><select name="service_type_id" class="form-select form-select-sm"><?php foreach ($serviceTypes as $st): ?><option value="<?= (int) $st['id'] ?>"><?= esc($st['name']) ?></option><?php endforeach; ?></select></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Interested Property</label><select name="preferred_property_id" class="form-select form-select-sm"><option value="">-- Any --</option><?php foreach ($properties as $p): ?><option value="<?= (int) $p['id'] ?>"><?= esc($p['property_code'] . ' - ' . $p['title']) ?></option><?php endforeach; ?></select></div>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Requirement Notes</label><textarea name="remarks" class="form-control form-control-sm" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" id="cpLeadSubmitBtn" class="btn btn-sm btn-navy">Submit Inquiry</button></div>
        </form>
    </div>
</div>

<!-- Lead Activity History Modal -->
<div class="modal fade" id="cpLeadHistoryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header"><h6 class="modal-title fw-bold" id="cpHistTitle">Lead Activity Timeline</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body small" id="cpHistBody">Loading activity history...</div>
        </div>
    </div>
</div>

<!-- Commission Breakdown Modal -->
<div class="modal fade" id="cpCommBreakdownModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h6 class="modal-title fw-bold" id="cpBdTitle">Commission Calculation Breakdown</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body small" id="cpBdBody"></div>
        </div>
    </div>
</div>

<!-- Commission Dispute Modal -->
<div class="modal fade" id="cpDisputeModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="cpDisputeForm">
            <div class="modal-header"><h6 class="modal-title fw-bold" id="cpDisputeTitle">Raise Commission Dispute</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label small fw-semibold">Dispute Reason / Discrepancy Details *</label><textarea name="dispute_reason" class="form-control form-control-sm" rows="3" minlength="5" required placeholder="Explain rate, deal amount, TDS, or payout issue..."></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-warning">Submit Dispute</button></div>
        </form>
    </div>
</div>

<!-- Partner KYC Upload Modal -->
<div class="modal fade" id="cpKycModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="cpKycForm" action="api/partners/kyc-upload" enctype="multipart/form-data">
            <div class="modal-header"><h6 class="modal-title fw-bold">Upload Partner KYC Document</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label small fw-semibold">Document Type</label><select name="document_type_id" class="form-select form-select-sm"><?php foreach ($docTypes as $dt): ?><option value="<?= (int) $dt['id'] ?>"><?= esc($dt['name']) ?></option><?php endforeach; ?></select></div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Document Number</label><input type="text" name="document_number" class="form-control form-control-sm"></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Expiry Date (if applicable)</label><input type="date" name="expiry_date" class="form-control form-control-sm"></div>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Remarks</label><input type="text" name="remarks" class="form-control form-control-sm"></div>
                <div class="mb-2"><label class="form-label small fw-semibold">File (PDF/Image) *</label><input type="file" name="kyc_file" class="form-control form-control-sm" required></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Upload KYC</button></div>
        </form>
    </div>
</div>

<!-- Partner Agreement Upload Modal -->
<div class="modal fade" id="cpAgreementModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="cpAgreementForm" action="api/partners/agreement-upload" enctype="multipart/form-data">
            <div class="modal-header"><h6 class="modal-title fw-bold">Upload / Renew Partner Agreement</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Start Date *</label><input type="date" name="agreement_start_date" class="form-control form-control-sm" value="<?= esc($partner['agreement_start_date'] ?? date('Y-m-d')) ?>" required></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Expiry Date *</label><input type="date" name="agreement_expiry_date" class="form-control form-control-sm" value="<?= esc($partner['agreement_expiry_date'] ?? date('Y-m-d', strtotime('+1 year'))) ?>" required></div>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Signed Agreement File (PDF/Image) *</label><input type="file" name="agreement_file" class="form-control form-control-sm" required></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Save Agreement</button></div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let activeDisputeCommId = 0;

async function checkCpDuplicate() {
    const mobile = document.getElementById('cpLeadMobile').value.trim();
    const email = document.getElementById('cpLeadEmail').value.trim();
    const box = document.getElementById('cpDupWarning');
    if (!mobile && !email) { box.classList.add('d-none'); return; }
    try {
        const res = await BalajiERP.request(`api/partners/check-duplicate?mobile=${encodeURIComponent(mobile)}&email=${encodeURIComponent(email)}`);
        const dups = (res.data && res.data.duplicates) || [];
        if (dups.length > 0) {
            box.innerHTML = `<i class="bi bi-shield-exclamation me-1"></i><strong>Duplicate Detected (${dups[0].lead_code}):</strong> ${dups[0].message}`;
            box.classList.remove('d-none');
        } else {
            box.classList.add('d-none');
        }
    } catch (e) {}
}

async function openCpLeadHistory(leadId) {
    document.getElementById('cpHistBody').innerHTML = 'Loading...';
    bootstrap.Modal.getOrCreateInstance(document.getElementById('cpLeadHistoryModal')).show();
    try {
        const res = await BalajiERP.request(`api/partners/lead-history/${leadId}`);
        const d = res.data;
        document.getElementById('cpHistTitle').textContent = `Lead Activity: ${d.lead.lead_code} (${d.lead.customer_name})`;
        let html = `<div class="mb-2"><strong>Stage:</strong> ${d.lead.stage_name || '-'} &middot; <strong>Consent:</strong> ${d.lead.consent_status}</div>`;
        html += `<h6 class="fw-bold mt-2">Site Visits (${d.visits.length})</h6>`;
        html += d.visits.length ? d.visits.map(v => `<div class="border-bottom py-1">${v.scheduled_at} &middot; <strong>${v.status}</strong> (${v.property_code || '-'}) ${v.feedback ? '- ' + v.feedback : ''}</div>`).join('') : '<div class="text-muted">No site visits scheduled.</div>';
        html += `<h6 class="fw-bold mt-3">Follow-ups (${d.followups.length})</h6>`;
        html += d.followups.length ? d.followups.map(f => `<div class="border-bottom py-1">${f.scheduled_at} &middot; <strong>${f.status}</strong> (${f.actor_name || ''}): ${f.notes || ''}</div>`).join('') : '<div class="text-muted">No follow-ups logged.</div>';
        html += `<h6 class="fw-bold mt-3">Call Logs (${d.calls.length})</h6>`;
        html += d.calls.length ? d.calls.map(c => `<div class="border-bottom py-1">${c.created_at} &middot; <strong>${c.outcome}</strong>: ${c.notes || ''}</div>`).join('') : '<div class="text-muted">No call logs yet.</div>';
        document.getElementById('cpHistBody').innerHTML = html;
    } catch (e) {
        document.getElementById('cpHistBody').innerHTML = `<div class="text-danger">${e.message || 'Unable to load history.'}</div>`;
    }
}

function openCommBreakdown(btn) {
    const cm = JSON.parse(btn.getAttribute('data-cm'));
    document.getElementById('cpBdTitle').textContent = `Calculation Breakdown — ${cm.code}`;
    document.getElementById('cpBdBody').innerHTML = `
        <table class="table table-sm mb-2">
            <tr><th>Deal / Property</th><td>${cm.deal_code} (${cm.property})</td></tr>
            <tr><th>Rule Version</th><td>${cm.rule_ver}</td></tr>
            <tr><th>Deal Value</th><td>${cm.deal_amt}</td></tr>
            <tr><th>Commission (${cm.rate})</th><td>${cm.gross}</td></tr>
            <tr><th>TDS (${cm.tds_pct})</th><td class="text-danger">- ${cm.tds_amt}</td></tr>
            <tr><th>Net Payable</th><td class="fw-bold text-success">${cm.net}</td></tr>
            <tr><th>Unique UTR / Ref</th><td>${cm.utr}</td></tr>
            <tr><th>Dispute</th><td>${cm.dispute}</td></tr>
        </table>
        <div class="p-2 bg-light border rounded">${cm.breakdown || 'Calculated on deal closure'}</div>
        ${cm.reversed ? `<div class="alert alert-danger py-1 px-2 mt-2 mb-0">Reversed: ${cm.reversed}</div>` : ''}`;
    bootstrap.Modal.getOrCreateInstance(document.getElementById('cpCommBreakdownModal')).show();
}

async function requestCpPayout(id) {
    if (!confirm('Submit payout release request to Finance for this approved commission?')) return;
    try {
        const res = await BalajiERP.request(`api/partners/commission/${id}/request-payout`, { method: 'POST', body: new FormData() });
        BalajiERP.toast(res.message);
        setTimeout(() => location.reload(), 600);
    } catch (e) {
        BalajiERP.toast(e.message || 'Request failed', 'danger');
    }
}

function openCpDispute(id, code) {
    activeDisputeCommId = id;
    document.getElementById('cpDisputeTitle').textContent = `Raise Dispute — ${code}`;
    bootstrap.Modal.getOrCreateInstance(document.getElementById('cpDisputeModal')).show();
}

document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('cpLeadMobile').addEventListener('blur', checkCpDuplicate);
    document.getElementById('cpLeadEmail').addEventListener('blur', checkCpDuplicate);
    BalajiERP.bindAjaxForm('#cpLeadForm', () => location.reload());
    BalajiERP.bindAjaxForm('#cpKycForm', () => location.reload());
    BalajiERP.bindAjaxForm('#cpAgreementForm', () => location.reload());
    document.getElementById('cpDisputeForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!activeDisputeCommId) return;
        try {
            const res = await BalajiERP.request(`api/partners/commission/${activeDisputeCommId}/dispute`, { method: 'POST', body: new FormData(e.target) });
            BalajiERP.toast(res.message);
            setTimeout(() => location.reload(), 600);
        } catch (err) {
            BalajiERP.toast(err.message || 'Failed to submit dispute', 'danger');
        }
    });

    const perfCtx = document.getElementById('cpPerfChart');
    if (perfCtx && window.Chart) {
        const rows = <?= json_encode($monthlyPerformance) ?>;
        new Chart(perfCtx, {
            type: 'bar',
            data: {
                labels: rows.map(r => r.month),
                datasets: [
                    { label: 'Leads', data: rows.map(r => r.leads), backgroundColor: '#1e3a5f' },
                    { label: 'Conversions', data: rows.map(r => r.conversions), backgroundColor: '#198754' }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
        });
    }
});
</script>
<?= $this->endSection() ?>