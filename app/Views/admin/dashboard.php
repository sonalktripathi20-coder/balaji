<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <span class="badge bg-navy text-white"><i class="bi bi-shield-lock-fill me-1"></i>Control Centre</span>
        <span class="badge bg-info-subtle text-info border border-info-subtle ms-1"><i class="bi bi-database-check me-1"></i>Live MySQL Dataset</span>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= base_url('admin/staff') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-people-fill me-1"></i>Staff Management</a>
        <a href="<?= base_url('tasks') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-plus-circle me-1"></i>Assign Task</a>
        <button type="button" class="btn btn-sm btn-outline-warning" onclick="runSmartAutomation()"><i class="bi bi-magic me-1"></i>Run Reminders</button>
        <a href="<?= base_url('admin/profit-loss') ?>" class="btn btn-sm btn-outline-success"><i class="bi bi-graph-up-arrow me-1"></i>P&amp;L</a>
        <a href="<?= base_url('admin/scorecard') ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-award me-1"></i>Scorecard</a>
        <a href="<?= base_url('admin/settings') ?>" class="btn btn-sm btn-navy"><i class="bi bi-sliders me-1"></i>Platform Settings</a>
    </div>
</div>

<!-- Executive & Control Centre KPIs -->
<div class="row g-3 mb-3">
    <div class="col-6 col-md-4 col-xl-2"><?= view('components/kpi_card', ['label' => 'Total Properties', 'value' => $kpis['total_properties'], 'icon' => 'bi-buildings', 'color' => 'primary', 'sub' => 'Avail: ' . $kpis['available_properties'] . ' | Rent: ' . $kpis['rented_properties'] . ' | Sold: ' . $kpis['sold_properties']]) ?></div>
    <div class="col-6 col-md-4 col-xl-2"><?= view('components/kpi_card', ['label' => 'Customers & Owners', 'value' => $kpis['total_customers'], 'icon' => 'bi-people', 'color' => 'info', 'sub' => 'Own: ' . $kpis['total_owners'] . ' | Ten: ' . $kpis['total_tenants']]) ?></div>
    <div class="col-6 col-md-4 col-xl-2"><?= view('components/kpi_card', ['label' => 'Active / Total Staff', 'value' => $kpis['active_staff'] . ' / ' . $kpis['total_staff'], 'icon' => 'bi-person-badge', 'color' => 'primary', 'sub' => 'Rate: ' . $kpis['task_completion_rate'] . '% tasks']) ?></div>
    <div class="col-6 col-md-4 col-xl-2"><?= view('components/kpi_card', ['label' => 'Overdue / Approvals', 'value' => $kpis['tasks_overdue'] . ' / ' . $kpis['pending_approvals'], 'icon' => 'bi-exclamation-diamond', 'color' => 'danger', 'sub' => 'Review: ' . $kpis['pending_review_tasks'] . ' | Exp: ' . $kpis['pending_expenses']]) ?></div>
    <div class="col-6 col-md-4 col-xl-2"><?= view('components/kpi_card', ['label' => 'Inquiries & Deals', 'value' => $kpis['active_inquiries'] . ' / ' . $kpis['successful_deals'], 'icon' => 'bi-trophy', 'color' => 'success', 'sub' => 'Pending Deals: ' . $kpis['pending_deals']]) ?></div>
    <div class="col-6 col-md-4 col-xl-2"><?= view('components/kpi_card', ['label' => 'Revenue vs Exp.', 'value' => format_inr_short($kpis['total_revenue']), 'icon' => 'bi-currency-rupee', 'color' => 'success', 'sub' => 'Exp: ' . format_inr_short($kpis['total_expenses'])]) ?></div>
</div>
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Available Units', 'value' => $kpis['available_properties'], 'icon' => 'bi-check-circle', 'color' => 'success']) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Outstanding Payments', 'value' => format_inr_short($kpis['outstanding_payments']), 'icon' => 'bi-receipt', 'color' => 'warning']) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Pending Commissions', 'value' => format_inr_short($kpis['pending_commissions']), 'icon' => 'bi-diagram-3', 'color' => 'info']) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Task Completion', 'value' => $kpis['tasks_completed'] . ' / ' . $kpis['tasks_total'], 'icon' => 'bi-check2-square', 'color' => 'primary', 'sub' => $kpis['task_completion_rate'] . '% completion rate']) ?></div>
</div>

<!-- Analytics Charts Row 1 -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0">Monthly Revenue vs Expenses (INR)</h6>
                <span class="text-muted small">Last 6 Months</span>
            </div>
            <div style="height:260px;"><canvas id="revExpChart"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2">Inquiry Conversion Funnel</h6>
            <div style="height:260px;"><canvas id="funnelChart"></canvas></div>
        </div>
    </div>
</div>

<!-- Analytics Charts Row 2 -->
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2">Properties by Location</h6>
            <div style="height:220px;"><canvas id="locChart"></canvas></div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2">Properties by Type</h6>
            <div style="height:220px;"><canvas id="typeChart"></canvas></div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2">Staff Performance (Deals)</h6>
            <div style="height:220px;"><canvas id="staffChart"></canvas></div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2">Channel Partner Performance</h6>
            <div style="height:220px;"><canvas id="partnerChart"></canvas></div>
        </div>
    </div>
</div>

<!-- Operational Tables Row -->
<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-calendar-event text-warning me-1"></i>Upcoming Agreement Expiries (60 Days)</h6>
                <a href="<?= base_url('agreements') ?>" class="small text-decoration-none">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead><tr><th>Code</th><th>Property</th><th>Tenant</th><th>Expiry</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php if (empty($expiringAgreements)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-3">No upcoming expiries within 60 days.</td></tr>
                    <?php else: foreach ($expiringAgreements as $ag): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($ag['agreement_code']) ?></td>
                            <td><?= esc($ag['property_code']) ?></td>
                            <td><?= esc($ag['tenant_name'] ?? 'N/A') ?></td>
                            <td><?= esc($ag['end_date']) ?></td>
                            <td><?= status_badge($ag['status']) ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-check2-square text-primary me-1"></i>Pending &amp; Overdue Tasks</h6>
                <a href="<?= base_url('tasks') ?>" class="small text-decoration-none">Manage Tasks</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead><tr><th>Task</th><th>Assignee</th><th>Priority</th><th>Deadline</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php if (empty($pendingTasks)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-3">All tasks are up to date.</td></tr>
                    <?php else: foreach ($pendingTasks as $tk): ?>
                        <tr>
                            <td><div class="fw-semibold"><?= esc($tk['task_code']) ?></div><small class="text-muted"><?= esc(mb_strimwidth($tk['title'], 0, 38, '...')) ?></small></td>
                            <td><?= esc($tk['assignee_name']) ?></td>
                            <td><?= status_badge($tk['priority']) ?></td>
                            <td class="small"><?= esc(date('d M', strtotime($tk['deadline']))) ?></td>
                            <td><?= status_badge($tk['status']) ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Payment Collection Overview, Staff Work Feed & Recent Activities -->
<div class="row g-3">
    <div class="col-lg-4">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0">Payment Collection Overview</h6>
                <a href="<?= base_url('invoices') ?>" class="small text-decoration-none">Invoices</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Status</th><th>Count</th><th>Billed</th><th>Balance</th></tr></thead>
                    <tbody>
                    <?php foreach ($paymentSummary as $ps): ?>
                        <tr>
                            <td><?= status_badge($ps['status']) ?></td>
                            <td><?= (int) $ps['cnt'] ?></td>
                            <td><?= format_inr($ps['total']) ?></td>
                            <td class="fw-semibold"><?= format_inr($ps['balance']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-activity text-success me-1"></i>Live Staff Activity Feed</h6>
                <a href="<?= base_url('admin/staff') ?>" class="small text-decoration-none">Monitor Staff</a>
            </div>
            <div class="list-group list-group-flush">
                <?php if (empty($staffActivityFeed)): ?>
                    <div class="text-muted small py-3 text-center">No staff task updates recorded yet.</div>
                <?php else: foreach ($staffActivityFeed as $sa): ?>
                    <div class="list-group-item px-0 py-2 small">
                        <div class="d-flex justify-content-between">
                            <strong><?= esc($sa['staff_name']) ?> &middot; <?= esc($sa['task_code']) ?></strong>
                            <span class="text-muted"><?= esc(date('d M H:i', strtotime($sa['created_at']))) ?></span>
                        </div>
                        <div class="text-muted"><?= esc(mb_strimwidth($sa['comment'], 0, 70, '...')) ?></div>
                        <?php if (! empty($sa['attachment_path'])): ?>
                            <a href="<?= base_url($sa['attachment_path']) ?>" target="_blank" class="badge bg-info-subtle text-info text-decoration-none mt-1"><i class="bi bi-paperclip"></i> Proof Attached</a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0">System Audit Feed</h6>
                <a href="<?= base_url('admin/audit') ?>" class="small text-decoration-none">Full Audit Log</a>
            </div>
            <div class="list-group list-group-flush">
                <?php foreach ($recentActivities as $act): ?>
                    <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-start">
                        <div>
                            <span class="badge bg-light text-dark border me-1"><?= esc($act['action']) ?></span>
                            <span class="small fw-medium"><?= esc(mb_strimwidth($act['description'], 0, 60, '...')) ?></span>
                            <div class="text-muted" style="font-size:0.72rem;">By <?= esc($act['user_name']) ?> (<?= esc($act['role_slug']) ?>)</div>
                        </div>
                        <small class="text-muted text-nowrap"><?= esc(date('d M H:i', strtotime($act['created_at']))) ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
async function runSmartAutomation() {
    try {
        const res = await BalajiERP.request('api/smart/run-automation', { method: 'POST' });
        BalajiERP.toast(res.message);
    } catch (e) { BalajiERP.toast(e.message, 'danger'); }
}
const chartsData = <?= json_encode($charts) ?>;
const palette = ['#0f223d', '#2563eb', '#0ea5e9', '#10b981', '#f59e0b', '#ef4444', '#6366f1'];

new Chart(document.getElementById('revExpChart'), {
    type: 'bar',
    data: {
        labels: chartsData.months,
        datasets: [
            { label: 'Revenue Collected', data: chartsData.revSeries, backgroundColor: '#0f223d', borderRadius: 4 },
            { label: 'Expenses', data: chartsData.expSeries, backgroundColor: '#f59e0b', borderRadius: 4 }
        ]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
});

new Chart(document.getElementById('funnelChart'), {
    type: 'bar',
    data: {
        labels: chartsData.funnel.map(x => x.label),
        datasets: [{ label: 'Leads', data: chartsData.funnel.map(x => Number(x.total)), backgroundColor: '#2563eb', borderRadius: 4 }]
    },
    options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
});

new Chart(document.getElementById('locChart'), {
    type: 'doughnut',
    data: {
        labels: chartsData.byLocation.map(x => x.label || 'Other'),
        datasets: [{ data: chartsData.byLocation.map(x => Number(x.total)), backgroundColor: palette }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } } } }
});

new Chart(document.getElementById('typeChart'), {
    type: 'pie',
    data: {
        labels: chartsData.byType.map(x => x.label || 'Other'),
        datasets: [{ data: chartsData.byType.map(x => Number(x.total)), backgroundColor: palette }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } } } }
});

new Chart(document.getElementById('staffChart'), {
    type: 'bar',
    data: {
        labels: chartsData.staffPerf.map(x => x.label.split(' ')[0]),
        datasets: [{ label: 'Deals', data: chartsData.staffPerf.map(x => Number(x.deal_count)), backgroundColor: '#10b981', borderRadius: 4 }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
});

new Chart(document.getElementById('partnerChart'), {
    type: 'bar',
    data: {
        labels: chartsData.partnerPerf.map(x => x.label.split(' ')[0]),
        datasets: [
            { label: 'Referrals', data: chartsData.partnerPerf.map(x => Number(x.referrals)), backgroundColor: '#0ea5e9', borderRadius: 4 },
            { label: 'Deals', data: chartsData.partnerPerf.map(x => Number(x.deals)), backgroundColor: '#0f223d', borderRadius: 4 }
        ]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { boxWidth: 10 } } } }
});
</script>
<?= $this->endSection() ?>
