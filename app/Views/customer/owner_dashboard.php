<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'My Properties', 'value' => count($properties), 'icon' => 'bi-house-check', 'color' => 'primary']) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Active Agreements', 'value' => count($agreements), 'icon' => 'bi-file-earmark-text', 'color' => 'info']) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Invoices Raised', 'value' => count($invoices), 'icon' => 'bi-receipt', 'color' => 'success']) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Property Expenses', 'value' => count($expenses), 'icon' => 'bi-cash-stack', 'color' => 'warning']) ?></div>
</div>

<div class="erp-card p-3 mb-3">
    <h6 class="fw-bold mb-2">My Registered Properties</h6>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead><tr><th>Code</th><th>Title</th><th>Location</th><th>Type</th><th>Expected Rent / Sale</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($properties as $p): ?>
                <tr>
                    <td class="fw-semibold"><?= esc($p['property_code']) ?></td>
                    <td><?= esc($p['title']) ?></td>
                    <td><?= esc($p['location_name'] ?? '-') ?></td>
                    <td><?= esc($p['property_type_name'] ?? '-') ?></td>
                    <td class="small">Rent: <?= format_inr($p['expected_rent']) ?> / Sale: <?= format_inr_short($p['expected_sale_price']) ?></td>
                    <td><?= status_badge($p['status']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2">Rental Agreements &amp; Tenants</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Agreement</th><th>Property</th><th>Tenant</th><th>Monthly Rent</th><th>Expiry</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($agreements as $ag): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($ag['agreement_code']) ?></td>
                        <td><?= esc($ag['property_code']) ?></td>
                        <td><?= esc($ag['tenant_name'] ?? 'Sale') ?></td>
                        <td><?= format_inr($ag['monthly_rent']) ?></td>
                        <td class="small"><?= esc($ag['end_date'] ?? 'N/A') ?></td>
                        <td><?= status_badge($ag['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2">Property Expenses &amp; Maintenance</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Code</th><th>Property</th><th>Category</th><th>Amount</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($expenses as $ex): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($ex['expense_code']) ?></td>
                        <td><?= esc($ex['property_code']) ?></td>
                        <td><?= esc($ex['category_name'] ?? '-') ?></td>
                        <td><?= format_inr($ex['amount']) ?></td>
                        <td><?= status_badge($ex['approval_status']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
