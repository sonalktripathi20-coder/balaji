<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Rented Units', 'value' => count($agreements), 'icon' => 'bi-house-door', 'color' => 'primary']) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Rent Invoices', 'value' => count($invoices), 'icon' => 'bi-receipt', 'color' => 'info']) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Payments Made', 'value' => count($payments), 'icon' => 'bi-check2-circle', 'color' => 'success']) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Maintenance Tickets', 'value' => count($maintenance), 'icon' => 'bi-tools', 'color' => 'warning']) ?></div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-7">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2">My Rental Agreements</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Code</th><th>Property</th><th>Owner</th><th>Rent</th><th>Expiry</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                <?php foreach ($agreements as $ag): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($ag['agreement_code']) ?></td>
                        <td><?= esc($ag['property_title']) ?></td>
                        <td><?= esc($ag['owner_name'] ?? '-') ?></td>
                        <td><?= format_inr($ag['monthly_rent']) ?></td>
                        <td class="small"><?= esc($ag['end_date'] ?? '-') ?></td>
                        <td><?= status_badge($ag['status']) ?></td>
                        <td>
                            <a href="<?= base_url('agreements/pdf/' . $ag['id']) ?>" class="btn btn-xs btn-outline-primary py-0 px-2 small"><i class="bi bi-file-pdf"></i> PDF</a>
                            <button class="btn btn-xs btn-outline-warning py-0 px-2 small" onclick="requestRenewal(<?= (int) $ag['id'] ?>)">Renew</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0">Rent Due &amp; Payment History</h6>
            </div>
            <table class="table table-sm mb-0">
                <thead><tr><th>Invoice</th><th>Total</th><th>Balance</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($invoices as $inv): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($inv['invoice_number']) ?><div class="small text-muted">Due: <?= esc($inv['due_date']) ?></div></td>
                        <td><?= format_inr($inv['total_amount']) ?></td>
                        <td class="fw-semibold text-danger"><?= format_inr($inv['balance_amount']) ?></td>
                        <td>
                            <?= status_badge($inv['status']) ?>
                            <a href="<?= base_url('invoices/pdf/' . $inv['id']) ?>" class="ms-1 small text-decoration-none" title="Download PDF"><i class="bi bi-download"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="erp-card p-3">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="fw-bold mb-0">Maintenance Complaints &amp; Receipts</h6>
        <a href="<?= base_url('maintenance') ?>" class="btn btn-sm btn-navy"><i class="bi bi-plus-lg me-1"></i>Raise Maintenance Request</a>
    </div>
    <div class="row g-3">
        <div class="col-md-6">
            <h6 class="small fw-semibold text-muted">Recent Receipts</h6>
            <ul class="list-group list-group-flush small">
                <?php foreach ($payments as $pm): ?>
                    <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                        <span><strong><?= esc($pm['receipt_number']) ?></strong> (<?= esc($pm['payment_mode'] ?? 'Transfer') ?>)</span>
                        <span><?= format_inr($pm['amount']) ?> <a href="<?= base_url('payments/receipt/' . $pm['id']) ?>" class="ms-2 text-primary"><i class="bi bi-file-earmark-pdf"></i></a></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="col-md-6">
            <h6 class="small fw-semibold text-muted">My Maintenance Requests</h6>
            <ul class="list-group list-group-flush small">
                <?php foreach ($maintenance as $m): ?>
                    <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                        <span><strong><?= esc($m['ticket_number']) ?></strong> - <?= esc($m['title']) ?></span>
                        <?= status_badge($m['status']) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
async function requestRenewal(agreementId) {
    try {
        const res = await BalajiERP.request('tenant/request-renewal/' + agreementId, { method: 'POST' });
        BalajiERP.toast(res.message);
    } catch (e) {
        BalajiERP.toast(e.message, 'danger');
    }
}
</script>
<?= $this->endSection() ?>
