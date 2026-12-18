<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div class="small text-muted">Isolated partner referral tracking, configurable rule versioning, payouts &amp; dispute control.</div>
    <div class="d-flex gap-2">
        <?php if (user_role() === 'channel_partner'): ?>
            <button class="btn btn-sm btn-navy" data-bs-toggle="modal" data-bs-target="#referralLeadModal"><i class="bi bi-plus-lg me-1"></i>Submit Customer Inquiry</button>
        <?php elseif (is_super_admin()): ?>
            <button class="btn btn-sm btn-navy" data-bs-toggle="modal" data-bs-target="#partnerModal"><i class="bi bi-person-plus me-1"></i>Register Partner</button>
        <?php endif; ?>
    </div>
</div>

<div class="erp-card p-3 mb-3">
    <h6 class="fw-bold mb-2">Channel Partners</h6>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead><tr><th>Partner ID</th><th>Company &amp; Contact</th><th>Referral Code</th><th>Rate %</th><th>KYC</th><th>Agreement</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($partners as $pt): ?>
                <tr>
                    <td class="fw-semibold"><?= esc($pt['partner_code']) ?></td>
                    <td><strong><?= esc($pt['company_name']) ?></strong><div class="small text-muted"><?= esc($pt['contact_name'] . ' · ' . $pt['mobile']) ?></div></td>
                    <td><code><?= esc($pt['referral_code']) ?></code></td>
                    <td><?= esc($pt['commission_rate_percent']) ?>%</td>
                    <td><?= status_badge($pt['kyc_status']) ?></td>
                    <td class="small"><?= esc($pt['agreement_code'] ?? '-') ?> <?= status_badge($pt['agreement_status'] ?? 'Pending') ?></td>
                    <td><?= $pt['is_active'] ? status_badge('Active') : status_badge('Inactive') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="erp-card p-3">
    <h6 class="fw-bold mb-2">Commission Ledger</h6>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead><tr><th>Code</th><th>Partner</th><th>Deal / Property</th><th>Gross / TDS</th><th>Net Payable</th><th>Approval</th><th>Payout / UTR</th><th>Dispute</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            <?php if (empty($commissions)): ?>
                <tr><td colspan="9" class="text-center text-muted py-4">No commission entries yet.</td></tr>
            <?php else: foreach ($commissions as $cm): ?>
                <?php
                    $isRev  = ! empty($cm['is_reversed']);
                    $dispSt = $cm['dispute_status'] ?? 'None';
                    $reqSt  = $cm['payout_request_status'] ?? 'None';
                ?>
                <tr class="<?= $isRev ? 'table-secondary' : '' ?>">
                    <td class="fw-semibold"><?= esc($cm['commission_code']) ?><div class="small text-muted">v<?= (int) ($cm['rule_version'] ?? 1) ?></div></td>
                    <td class="small"><?= esc($cm['company_name']) ?></td>
                    <td class="small"><?= esc($cm['deal_code'] . ' (' . $cm['property_code'] . ')') ?></td>
                    <td class="small"><div><?= format_inr($cm['commission_amount']) ?></div><div class="text-muted">TDS: -<?= format_inr($cm['tds_amount']) ?></div></td>
                    <td class="fw-semibold"><?= format_inr($cm['net_payable']) ?></td>
                    <td class="small">
                        <?php if ($isRev): ?><span class="badge bg-dark">Reversed</span>
                        <?php else: ?><?= status_badge($cm['approval_status']) ?><?php endif; ?>
                    </td>
                    <td class="small">
                        <?= status_badge($cm['payout_status']) ?>
                        <?php if ($reqSt === 'Requested' && $cm['payout_status'] === 'Pending'): ?><div class="text-info">Partner Requested</div><?php endif; ?>
                        <?php if (! empty($cm['payment_reference'])): ?><div class="text-muted"><?= esc($cm['payment_reference']) ?></div><?php endif; ?>
                    </td>
                    <td class="small">
                        <?php if ($dispSt !== 'None'): ?>
                            <?= status_badge($dispSt === 'Open' ? 'Warning' : ($dispSt === 'Resolved' ? 'Verified' : 'Rejected')) ?>
                            <div class="text-muted"><?= esc(mb_strimwidth((string) $cm['dispute_reason'], 0, 30, '...')) ?></div>
                        <?php else: ?><span class="text-muted">None</span><?php endif; ?>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="<?= base_url('partner/commission-pdf/' . $cm['id']) ?>" class="btn btn-xs btn-outline-primary py-0 px-2 small"><i class="bi bi-file-pdf"></i> Statement</a>
                        <?php if (has_permission('channel_partners.approve_commission') && ! $isRev && $cm['approval_status'] === 'Pending'): ?>
                            <button class="btn btn-xs btn-outline-success py-0 px-2 small" onclick="commAction(<?= (int) $cm['id'] ?>,'approve')">Approve</button>
                        <?php endif; ?>
                        <?php if (has_permission('channel_partners.approve_commission') && ! $isRev && $cm['payout_status'] === 'Pending' && $dispSt !== 'Open'): ?>
                            <button class="btn btn-xs btn-outline-dark py-0 px-2 small" onclick="payCommission(<?= (int) $cm['id'] ?>)">Mark Paid</button>
                        <?php endif; ?>
                        <?php if (has_permission('channel_partners.approve_commission') && $dispSt === 'Open'): ?>
                            <button class="btn btn-xs btn-outline-warning py-0 px-2 small" onclick="resolveDispute(<?= (int) $cm['id'] ?>)">Resolve Dispute</button>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Partner Registration Modal -->
<div class="modal fade" id="partnerModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="partnerForm" action="<?= base_url('api/partners/save') ?>">
            <div class="modal-header"><h6 class="modal-title fw-bold">Register Channel Partner</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label small fw-semibold">Company Name *</label><input type="text" name="company_name" class="form-control form-control-sm" required></div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Contact Name *</label><input type="text" name="contact_name" class="form-control form-control-sm" required></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Mobile *</label><input type="text" name="mobile" class="form-control form-control-sm" required></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Email *</label><input type="email" name="email" class="form-control form-control-sm" required></div>
                    <div class="col-6"><label class="form-label small fw-semibold">City</label><input type="text" name="city" class="form-control form-control-sm"></div>
                    <div class="col-6"><label class="form-label small fw-semibold">PAN</label><input type="text" name="pan_number" class="form-control form-control-sm"></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Commission %</label><input type="number" step="0.01" name="commission_rate_percent" class="form-control form-control-sm" value="1.50"></div>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Save Partner</button></div>
        </form>
    </div>
</div>

<!-- Partner Submit Referral Lead Modal -->
<div class="modal fade" id="referralLeadModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="referralLeadForm" action="<?= base_url('api/partners/submit-lead') ?>">
            <div class="modal-header"><h6 class="modal-title fw-bold">Submit Referred Customer Inquiry</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="lead_source_id" value="7">
                <div class="mb-2"><label class="form-label small fw-semibold">Customer Name *</label><input type="text" name="customer_name" class="form-control form-control-sm" required></div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Mobile *</label><input type="text" name="mobile" class="form-control form-control-sm" required></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Email</label><input type="email" name="email" class="form-control form-control-sm"></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Service</label><select name="service_type_id" class="form-select form-select-sm"><?php foreach ($serviceTypes as $st): ?><option value="<?= (int) $st['id'] ?>"><?= esc($st['name']) ?></option><?php endforeach; ?></select></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Property</label><select name="preferred_property_id" class="form-select form-select-sm"><option value="">-- Any --</option><?php foreach ($properties as $p): ?><option value="<?= (int) $p['id'] ?>"><?= esc($p['property_code']) ?></option><?php endforeach; ?></select></div>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Requirement Notes</label><textarea name="remarks" class="form-control form-control-sm" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Submit Referral</button></div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
async function commAction(id, act, extra = {}) {
    const fd = new FormData(); fd.append('action', act);
    Object.entries(extra).forEach(([k, v]) => fd.append(k, v));
    try {
        const res = await BalajiERP.request('api/partners/commission/' + id, { method: 'POST', body: fd });
        BalajiERP.toast(res.message); setTimeout(() => location.reload(), 600);
    } catch (e) {
        BalajiERP.toast(e.message || 'Action failed', 'danger');
    }
}
function payCommission(id) {
    const ref = prompt('Enter unique UTR / Bank Transaction Reference (leave blank for auto-UTR):', '');
    if (ref === null) return;
    commAction(id, 'pay', { payment_reference: ref.trim() });
}
function resolveDispute(id) {
    const resolution = prompt('Enter dispute resolution notes:');
    if (!resolution) return;
    commAction(id, 'resolve_dispute', { resolution, dispute_outcome: 'Resolved' });
}
document.addEventListener('DOMContentLoaded', () => {
    BalajiERP.bindAjaxForm('#partnerForm', () => location.reload());
    BalajiERP.bindAjaxForm('#referralLeadForm', () => { BalajiERP.toast('Referral submitted!'); location.reload(); });
});
</script>
<?= $this->endSection() ?>