<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Assigned Leads', 'value' => $counts['assignedLeads'], 'icon' => 'bi-people', 'color' => 'primary']) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Calls Logged Today', 'value' => $counts['callsToday'], 'icon' => 'bi-telephone-outbound', 'color' => 'info']) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Pending Follow-ups', 'value' => $counts['pendingCalls'], 'icon' => 'bi-clock-history', 'color' => 'warning']) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Converted Calls', 'value' => $counts['converted'], 'icon' => 'bi-check2-circle', 'color' => 'success']) ?></div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0">Priority Calling Queue</h6>
                <a href="<?= base_url('telecalling') ?>" class="btn btn-sm btn-navy">Open Telecalling Desk</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead><tr><th>Lead</th><th>Customer</th><th>Source</th><th>Priority</th><th>Stage</th></tr></thead>
                    <tbody>
                    <?php foreach ($leads as $l): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($l['lead_code']) ?></td>
                            <td><?= esc($l['customer_name']) ?><div class="small text-muted"><?= esc($l['mobile']) ?></div></td>
                            <td class="small"><?= esc($l['source_name'] ?? '-') ?></td>
                            <td><?= status_badge($l['priority']) ?></td>
                            <td><?= status_badge($l['stage_name'] ?? 'New Lead') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2">Recent Call Logs</h6>
            <div class="list-group list-group-flush">
                <?php if (empty($recentCalls)): ?>
                    <div class="text-muted small py-3">No calls logged yet.</div>
                <?php else: foreach ($recentCalls as $c): ?>
                    <div class="list-group-item px-0 py-2">
                        <div class="d-flex justify-content-between">
                            <strong class="small"><?= esc($c['customer_name'] ?? $c['phone_number']) ?></strong>
                            <?= status_badge($c['outcome']) ?>
                        </div>
                        <div class="text-muted small"><?= esc($c['notes']) ?></div>
                        <small class="text-muted"><?= esc($c['call_type']) ?> &middot; <?= esc(date('d M H:i', strtotime($c['called_at']))) ?></small>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
