<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="base-url" content="<?= esc(base_url()) ?>">
    <meta name="csrf-token" content="<?= esc(csrf_hash()) ?>">
    <title><?= $portalMode === 'owner' ? 'Property Owner' : 'Tenant' ?> Self-Service Portal | <?= esc($companyName) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/erp.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg bg-navy navbar-dark px-3 px-md-4 py-2">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold d-flex align-items-center gap-2 fs-6">
            <i class="bi bi-buildings-fill"></i> <?= esc($companyName) ?> &middot; <?= $portalMode === 'owner' ? 'Owner Self-Service Portal' : 'Tenant Self-Service Portal' ?>
        </span>
        <div class="d-flex align-items-center gap-2 ms-auto">
            <?php if (is_super_admin()): ?>
                <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-sm btn-outline-light">Admin Dashboard</a>
            <?php endif; ?>
            <a href="<?= base_url('chat') ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-robot me-1"></i>AI Support</a>
            <span class="text-white-50 small d-none d-sm-inline"><?= esc($authUser['full_name'] ?? '') ?></span>
            <a href="<?= base_url('logout') ?>" class="btn btn-sm btn-light">Sign Out</a>
        </div>
    </div>
</nav>

<div class="container py-4">
    <!-- Summary Bar -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => $portalMode === 'owner' ? 'My Properties' : 'Rented Units', 'value' => count($properties), 'icon' => 'bi-house-check', 'color' => 'primary']) ?></div>
        <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Agreements', 'value' => count($agreements), 'icon' => 'bi-file-earmark-text', 'color' => 'info']) ?></div>
        <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Invoices', 'value' => count($invoices), 'icon' => 'bi-receipt', 'color' => 'warning']) ?></div>
        <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Maintenance Requests', 'value' => count($maintenance), 'icon' => 'bi-tools', 'color' => 'danger']) ?></div>
    </div>

    <!-- Notifications & Expiry Reminders -->
    <?php if (! empty($notifications)): ?>
    <div class="erp-card p-3 mb-3">
        <h6 class="fw-bold mb-2"><i class="bi bi-bell text-warning me-1"></i>My Notifications &amp; Expiry Reminders</h6>
        <div class="row g-2">
            <?php foreach (array_slice($notifications, 0, 4) as $n): ?>
                <div class="col-md-6">
                    <div class="border rounded p-2 small bg-white">
                        <div class="d-flex justify-content-between"><strong class="text-dark"><?= esc($n['title']) ?></strong><span class="badge bg-light text-muted border"><?= esc($n['type']) ?></span></div>
                        <div class="text-muted"><?= esc($n['message']) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Properties & Rental Agreements -->
    <div class="row g-3 mb-3">
        <div class="col-lg-6">
            <div class="erp-card p-3 h-100">
                <h6 class="fw-bold mb-2"><?= $portalMode === 'owner' ? 'My Registered Properties' : 'My Rented Property' ?></h6>
                <table class="table table-sm mb-0">
                    <thead><tr><th>Code</th><th>Title</th><th>Location</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php foreach ($properties as $p): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($p['property_code']) ?></td>
                            <td><?= esc($p['title']) ?></td>
                            <td class="small"><?= esc($p['location_name'] ?? '-') ?></td>
                            <td><?= status_badge($p['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="erp-card p-3 h-100">
                <h6 class="fw-bold mb-2">Rental Agreements &amp; Downloads</h6>
                <table class="table table-sm mb-0">
                    <thead><tr><th>Agreement</th><th>Rent</th><th>Expiry</th><th>Status</th><th>Action</th></tr></thead>
                    <tbody>
                    <?php foreach ($agreements as $ag): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($ag['agreement_code']) ?><div class="small text-muted"><?= esc($ag['property_code']) ?></div></td>
                            <td><?= format_inr($ag['monthly_rent']) ?></td>
                            <td class="small"><?= esc($ag['end_date'] ?? 'Ongoing') ?></td>
                            <td><?= status_badge($ag['status']) ?></td>
                            <td class="text-nowrap">
                                <a href="<?= base_url('agreements/pdf/' . $ag['id']) ?>" class="btn btn-xs btn-outline-primary py-0 px-2 small">PDF</a>
                                <?php if ($portalMode === 'tenant' && in_array($ag['status'], ['Active', 'Expiring Soon'], true)): ?>
                                    <button class="btn btn-xs btn-outline-warning py-0 px-2 small" onclick="requestRenewal(<?= (int)$ag['id'] ?>)">Renew</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Invoices, Payments & Documents -->
    <div class="row g-3 mb-3">
        <div class="col-lg-6">
            <div class="erp-card p-3 h-100">
                <h6 class="fw-bold mb-2">Invoices &amp; Upcoming Due Dates</h6>
                <table class="table table-sm mb-0">
                    <thead><tr><th>Invoice</th><th>Due Date</th><th>Total</th><th>Balance</th><th>Status</th><th>PDF</th></tr></thead>
                    <tbody>
                    <?php foreach ($invoices as $inv): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($inv['invoice_number']) ?></td>
                            <td class="small"><?= esc($inv['due_date']) ?></td>
                            <td><?= format_inr($inv['total_amount']) ?></td>
                            <td class="fw-semibold text-danger"><?= format_inr($inv['balance_amount']) ?></td>
                            <td><?= status_badge($inv['status']) ?></td>
                            <td><a href="<?= base_url('invoices/pdf/' . $inv['id']) ?>" class="small"><i class="bi bi-file-pdf"></i></a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="erp-card p-3 h-100">
                <h6 class="fw-bold mb-2">Payment History &amp; Receipts</h6>
                <table class="table table-sm mb-0">
                    <thead><tr><th>Receipt</th><th>Date</th><th>Mode</th><th>Amount</th><th>PDF</th></tr></thead>
                    <tbody>
                    <?php if (empty($payments)): ?><tr><td colspan="5" class="text-center text-muted py-3">No payments recorded.</td></tr>
                    <?php else: foreach ($payments as $pm): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($pm['receipt_number']) ?></td>
                            <td class="small"><?= esc($pm['payment_date']) ?></td>
                            <td class="small"><?= esc($pm['payment_mode'] ?? 'Transfer') ?></td>
                            <td><?= format_inr($pm['amount']) ?></td>
                            <td><a href="<?= base_url('payments/receipt/' . $pm['id']) ?>" class="small"><i class="bi bi-file-pdf"></i></a></td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Maintenance Requests & Documents -->
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="erp-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold mb-0">Maintenance Requests</h6>
                    <button class="btn btn-sm btn-navy" data-bs-toggle="modal" data-bs-target="#portalMaintModal"><i class="bi bi-plus-lg me-1"></i>Raise Request</button>
                </div>
                <table class="table table-sm mb-0">
                    <thead><tr><th>Ticket</th><th>Property</th><th>Issue</th><th>Priority</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php if (empty($maintenance)): ?><tr><td colspan="5" class="text-center text-muted py-3">No maintenance tickets raised.</td></tr>
                    <?php else: foreach ($maintenance as $m): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($m['ticket_number']) ?></td>
                            <td class="small"><?= esc($m['property_code']) ?></td>
                            <td class="small"><?= esc($m['title']) ?></td>
                            <td><?= status_badge($m['priority']) ?></td>
                            <td><?= status_badge($m['status']) ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="erp-card p-3 h-100">
                <h6 class="fw-bold mb-2">Permitted Documents</h6>
                <ul class="list-group list-group-flush small">
                    <?php if (empty($documents)): ?><li class="list-group-item px-0 text-muted">No uploaded property documents yet.</li>
                    <?php else: foreach ($documents as $d): ?>
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <span><strong><?= esc($d['property_code']) ?>:</strong> <?= esc($d['title']) ?></span>
                            <a href="<?= base_url($d['file_path']) ?>" target="_blank" class="btn btn-xs btn-outline-primary py-0 px-2">Download</a>
                        </li>
                    <?php endforeach; endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Maintenance Modal -->
<div class="modal fade" id="portalMaintModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="portalMaintForm" action="<?= base_url('api/maintenance/save') ?>">
            <div class="modal-header"><h6 class="modal-title fw-bold">Submit Maintenance Request</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label small fw-semibold">Property *</label>
                    <select name="property_id" class="form-select form-select-sm" required>
                        <?php foreach ($properties as $p): ?><option value="<?= (int)$p['id'] ?>"><?= esc($p['property_code'] . ' - ' . $p['title']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Category</label><select name="category" class="form-select form-select-sm"><option>Plumbing</option><option>Electrical</option><option>HVAC / AC</option><option>Carpentry</option><option>General</option></select></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Priority</label><select name="priority" class="form-select form-select-sm"><option>Low</option><option selected>Medium</option><option>High</option><option>Urgent</option></select></div>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Issue Title *</label><input type="text" name="title" class="form-control form-control-sm" required></div>
                <div class="mb-2"><label class="form-label small fw-semibold">Description</label><textarea name="description" class="form-control form-control-sm" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Submit Request</button></div>
        </form>
    </div>
</div>

<div class="toast-container position-fixed top-0 end-0 p-3" id="erpToastContainer"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/erp.js') ?>"></script>
<script>
async function requestRenewal(id) {
    try {
        const res = await BalajiERP.request('tenant/request-renewal/' + id, { method: 'POST' });
        BalajiERP.toast(res.message);
    } catch (e) { BalajiERP.toast(e.message, 'danger'); }
}
document.addEventListener('DOMContentLoaded', () => {
    BalajiERP.bindAjaxForm('#portalMaintForm', () => location.reload());
});
</script>
</body>
</html>
