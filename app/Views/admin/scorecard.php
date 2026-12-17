<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="erp-card p-3 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="fw-bold mb-0">Individual Staff Performance Scorecards (Live MySQL Data)</h6>
        <a href="<?= base_url('reports/staff_performance') ?>" class="btn btn-sm btn-outline-primary">Export Team Report</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead>
                <tr>
                    <th>Staff</th><th>Role / Dept</th><th>Tasks (Done / Total)</th><th>Overdue</th><th>Completion %</th>
                    <th>Leads</th><th>Follow-ups</th><th>Calls</th><th>Conversions</th><th>Deals (Value)</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($cards as $c): ?>
                <tr>
                    <td><div class="fw-semibold"><?= esc($c['full_name']) ?></div><small class="text-muted"><?= esc($c['staff_code'] ?? '-') ?></small></td>
                    <td class="small"><?= esc($c['role_name']) ?><div class="text-muted"><?= esc($c['department'] ?? '-') ?></div></td>
                    <td><strong><?= $c['tasksCompleted'] ?></strong> / <?= $c['tasksAssigned'] ?></td>
                    <td class="<?= $c['tasksOverdue'] > 0 ? 'text-danger fw-bold' : 'text-muted' ?>"><?= $c['tasksOverdue'] ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height:6px;min-width:60px;">
                                <div class="progress-bar bg-<?= $c['completionRate'] >= 70 ? 'success' : 'warning' ?>" style="width:<?= $c['completionRate'] ?>%"></div>
                            </div>
                            <span class="small fw-semibold"><?= $c['completionRate'] ?>%</span>
                        </div>
                    </td>
                    <td><?= $c['leadsHandled'] ?></td>
                    <td><?= $c['followupsDone'] ?></td>
                    <td><?= $c['callsMade'] ?></td>
                    <td class="text-success fw-semibold"><?= $c['conversions'] ?></td>
                    <td class="small"><strong><?= $c['dealsHandled'] ?></strong> (<?= format_inr_short($c['dealVolume']) ?>)</td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2">Team Task Completion vs Leads Comparison</h6>
            <div style="height:240px;"><canvas id="teamCompareChart"></canvas></div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2">Monthly Team Activity Trend</h6>
            <div style="height:240px;"><canvas id="teamTrendChart"></canvas></div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const cards = <?= json_encode($cards) ?>;
const trend = <?= json_encode($trend) ?>;
new Chart(document.getElementById('teamCompareChart'), {
    type: 'bar',
    data: {
        labels: cards.map(c => c.full_name.split(' ')[0]),
        datasets: [
            { label: 'Tasks Done', data: cards.map(c => c.tasksCompleted), backgroundColor: '#10b981', borderRadius: 4 },
            { label: 'Leads', data: cards.map(c => c.leadsHandled), backgroundColor: '#2563eb', borderRadius: 4 },
            { label: 'Calls', data: cards.map(c => c.callsMade), backgroundColor: '#f59e0b', borderRadius: 4 }
        ]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
});
new Chart(document.getElementById('teamTrendChart'), {
    type: 'line',
    data: {
        labels: trend.labels,
        datasets: [
            { label: 'Deals Created', data: trend.deals, borderColor: '#0f223d', tension: 0.3 },
            { label: 'Calls Logged', data: trend.calls, borderColor: '#2563eb', tension: 0.3 }
        ]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
});
</script>
<?= $this->endSection() ?>
