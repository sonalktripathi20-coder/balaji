<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div class="small text-muted">Live Profit &amp; Loss computed directly from MySQL invoices, payments, expenses &amp; partner commissions.</div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('reports/export/pdf/profit_loss') ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-file-earmark-pdf me-1"></i>Download P&amp;L PDF</a>
        <a href="<?= base_url('reports/export/excel/profit_loss') ?>" class="btn btn-sm btn-outline-success"><i class="bi bi-file-earmark-excel me-1"></i>Download P&amp;L Excel</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Total Billed Revenue', 'value' => format_inr_short($summary['totalBilled']), 'icon' => 'bi-receipt', 'color' => 'primary', 'sub' => 'Deals: ' . format_inr_short($summary['dealRevenue']) . ' | Rent: ' . format_inr_short($summary['rentalIncome'])]) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Invoice Collections (Cash)', 'value' => format_inr_short($summary['totalCollected']), 'icon' => 'bi-currency-rupee', 'color' => 'success', 'sub' => 'Outstanding: ' . format_inr_short($summary['pendingPayments'])]) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Expenses & Commissions', 'value' => format_inr_short($summary['totalExpenses'] + $summary['partnerComms']), 'icon' => 'bi-wallet2', 'color' => 'danger', 'sub' => 'Exp: ' . format_inr_short($summary['totalExpenses']) . ' | CP: ' . format_inr_short($summary['partnerComms'])]) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Net Profit (Cash / Accrual)', 'value' => format_inr_short($summary['netProfitCash']), 'icon' => 'bi-graph-up-arrow', 'color' => $summary['netProfitCash'] >= 0 ? 'success' : 'danger', 'sub' => 'Accrual: ' . format_inr_short($summary['netProfitAccrual'])]) ?></div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2">Monthly Collections vs Expenses &amp; Net Cashflow</h6>
            <div style="height:260px;"><canvas id="plChart"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2">Financial Year Comparison</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>FY</th><th>Invoices</th><th>Billed</th><th>Collected</th><th>Pending</th></tr></thead>
                <tbody>
                <?php foreach ($fyRows as $fy): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($fy['financial_year']) ?></td>
                        <td><?= (int)$fy['inv_count'] ?></td>
                        <td class="small"><?= format_inr_short($fy['billed']) ?></td>
                        <td class="small text-success"><?= format_inr_short($fy['collected']) ?></td>
                        <td class="small text-danger"><?= format_inr_short($fy['pending']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="erp-card p-3">
    <h6 class="fw-bold mb-2">Monthly Profit &amp; Loss Breakdown</h6>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead><tr><th>Month</th><th>Billed Revenue</th><th>Collections</th><th>Expenses</th><th>Paid Commissions</th><th>Net Cash Profit / (Loss)</th></tr></thead>
            <tbody>
            <?php foreach ($monthly as $m): ?>
                <tr>
                    <td class="fw-semibold"><?= esc($m['month']) ?></td>
                    <td><?= format_inr($m['billed']) ?></td>
                    <td class="text-success"><?= format_inr($m['collected']) ?></td>
                    <td class="text-danger"><?= format_inr($m['expenses']) ?></td>
                    <td><?= format_inr($m['commissions']) ?></td>
                    <td class="fw-bold <?= $m['net_cash'] >= 0 ? 'text-success' : 'text-danger' ?>"><?= format_inr($m['net_cash']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const plData = <?= json_encode($monthly) ?>;
new Chart(document.getElementById('plChart'), {
    type: 'bar',
    data: {
        labels: plData.map(x => x.month),
        datasets: [
            { label: 'Collections', data: plData.map(x => x.collected), backgroundColor: '#10b981', borderRadius: 4 },
            { label: 'Expenses', data: plData.map(x => x.expenses), backgroundColor: '#ef4444', borderRadius: 4 },
            { label: 'Net Cash Profit', data: plData.map(x => x.net_cash), backgroundColor: '#0f223d', borderRadius: 4 }
        ]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
});
</script>
<?= $this->endSection() ?>
