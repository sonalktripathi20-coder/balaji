<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<!-- Personal Staff KPI Strip (Employee-scoped only) -->
<div class="row g-3 mb-3">
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'My Pending Tasks', 'value' => max(0, $counts['totalTasks'] - $counts['completedTasks']), 'icon' => 'bi-list-check', 'color' => 'warning', 'sub' => 'Overdue: ' . $counts['overdueTasks']]) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'My Assigned Properties', 'value' => $counts['myProperties'], 'icon' => 'bi-building', 'color' => 'primary']) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'My Active Leads', 'value' => $counts['myLeads'], 'icon' => 'bi-funnel', 'color' => 'info', 'sub' => 'Deals: ' . $counts['myDeals']]) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'My Task Completion', 'value' => $counts['completionRate'] . '%', 'icon' => 'bi-award', 'color' => 'success', 'sub' => $counts['completedTasks'] . ' / ' . $counts['totalTasks'] . ' completed']) ?></div>
</div>

<!-- Super Admin Instructions / Announcements -->
<?php if (! empty($announcements)): ?>
<div class="erp-card p-3 mb-3 border-start border-4 border-primary">
    <h6 class="fw-bold mb-2"><i class="bi bi-megaphone text-primary me-1"></i>Instructions from Super Admin</h6>
    <div class="row g-2">
        <?php foreach ($announcements as $an): ?>
            <div class="col-md-6">
                <div class="bg-light border rounded p-2 small">
                    <div class="d-flex justify-content-between">
                        <strong><?= esc($an['title']) ?></strong>
                        <span class="badge bg-<?= $an['priority']==='Urgent'?'danger':($an['priority']==='High'?'warning':'secondary') ?>-subtle text-dark"><?= esc($an['priority']) ?></span>
                    </div>
                    <div class="text-muted mt-1"><?= esc($an['message']) ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<?php if (! empty($extraShortcuts)): ?>
<div class="erp-card p-3 mb-3">
    <div class="small fw-bold text-uppercase text-muted mb-2">Modules Authorized for Your Account</div>
    <div class="d-flex flex-wrap gap-2">
        <?php foreach ($extraShortcuts as $sc): ?>
            <a href="<?= base_url($sc['url']) ?>" class="btn btn-sm btn-outline-<?= esc($sc['color']) ?>">
                <i class="bi <?= esc($sc['icon']) ?> me-1"></i><?= esc($sc['label']) ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Dedicated Telecalling Module Embedded Inside Staff Dashboard (for Authorized Callers Only) -->
<?php if ($telecallingStats !== null): ?>
<div class="erp-card p-3 mb-3 border-primary border-opacity-25">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
        <div>
            <h6 class="fw-bold mb-0"><i class="bi bi-headset text-primary me-1"></i>Telecalling Desk Overview (Authorized Caller)</h6>
            <small class="text-muted">Daily calling performance, callbacks, conversions &amp; overdue follow-ups</small>
        </div>
        <a href="<?= base_url('staff/telecalling') ?>" class="btn btn-sm btn-navy"><i class="bi bi-telephone-outbound me-1"></i>Open Full Calling Workspace</a>
    </div>
    <div class="row g-2 text-center">
        <div class="col-6 col-md-2"><div class="bg-light rounded p-2"><div class="fw-bold fs-5"><?= $telecallingStats['daily_calls'] ?></div><div class="small text-muted">Calls Today</div></div></div>
        <div class="col-6 col-md-2"><div class="bg-light rounded p-2"><div class="fw-bold fs-5"><?= $telecallingStats['total_calls'] ?></div><div class="small text-muted">Total Logged</div></div></div>
        <div class="col-6 col-md-2"><div class="bg-light rounded p-2"><div class="fw-bold fs-5 text-warning"><?= $telecallingStats['pending_callbacks'] ?></div><div class="small text-muted">Callbacks</div></div></div>
        <div class="col-6 col-md-2"><div class="bg-light rounded p-2"><div class="fw-bold fs-5 text-primary"><?= $telecallingStats['successful_connects'] ?></div><div class="small text-muted">Connected</div></div></div>
        <div class="col-6 col-md-2"><div class="bg-light rounded p-2"><div class="fw-bold fs-5 text-success"><?= $telecallingStats['conversions'] ?></div><div class="small text-muted">Conversions</div></div></div>
        <div class="col-6 col-md-2"><div class="bg-light rounded p-2"><div class="fw-bold fs-5 text-danger"><?= $telecallingStats['overdue_followups'] ?></div><div class="small text-muted">Overdue</div></div></div>
    </div>
</div>
<?php endif; ?>

<!-- My Tasks & Deadlines + My Leads -->
<div class="row g-3 mb-3">
    <div class="col-lg-6">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-check2-square text-warning me-1"></i>My Assigned Tasks &amp; Deadlines</h6>
                <a href="<?= base_url('tasks') ?>" class="btn btn-sm btn-navy">Open Task Workspace</a>
            </div>
            <div class="list-group list-group-flush">
                <?php if (empty($tasks)): ?>
                    <div class="text-muted small py-3 text-center">No pending tasks assigned to you.</div>
                <?php else: foreach ($tasks as $t): ?>
                    <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-start">
                        <div>
                            <div class="fw-semibold small"><?= esc($t['task_code']) ?> &middot; <?= esc($t['title']) ?></div>
                            <small class="text-muted">Due: <?= esc(date('d M Y H:i', strtotime($t['deadline']))) ?> &middot; Priority: <?= esc($t['priority']) ?></small>
                            <?php if (! empty($t['admin_feedback'])): ?>
                                <div class="text-danger small mt-1"><i class="bi bi-chat-square-quote me-1"></i>Admin Feedback: <?= esc($t['admin_feedback']) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="text-end">
                            <?= status_badge($t['status']) ?>
                            <div class="mt-1"><a href="<?= base_url('tasks') ?>" class="small text-decoration-none">Update / Proof</a></div>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-funnel text-primary me-1"></i>My Assigned Leads &amp; Follow-ups</h6>
                <?php if (has_permission('leads.view')): ?><a href="<?= base_url('leads') ?>" class="btn btn-sm btn-outline-primary">Manage Leads</a><?php endif; ?>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-2">
                    <thead><tr><th>Lead</th><th>Customer</th><th>Priority</th><th>Stage</th></tr></thead>
                    <tbody>
                    <?php if (empty($leads)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-3">No leads assigned yet.</td></tr>
                    <?php else: foreach ($leads as $l): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($l['lead_code']) ?></td>
                            <td><?= esc($l['customer_name']) ?><div class="text-muted small"><?= esc($l['mobile']) ?></div></td>
                            <td><?= status_badge($l['priority']) ?></td>
                            <td><?= status_badge($l['stage_name'] ?? 'New Lead') ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
            <h6 class="small fw-bold text-muted mt-2 mb-1">Scheduled Customer Follow-ups</h6>
            <div class="list-group list-group-flush">
                <?php if (empty($followups)): ?><div class="text-muted small">No upcoming follow-ups.</div>
                <?php else: foreach ($followups as $f): ?>
                    <div class="list-group-item px-0 py-1 d-flex justify-content-between small">
                        <span><strong><?= esc($f['lead_code']) ?></strong> - <?= esc($f['customer_name']) ?></span>
                        <span class="text-primary"><?= esc(date('d M H:i', strtotime($f['scheduled_at']))) ?></span>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- My Properties & My Deals -->
<div class="row g-3 mb-3">
    <?php if (has_permission('properties.view')): ?>
    <div class="col-lg-7">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0">My Assigned Properties</h6>
                <a href="<?= base_url('properties') ?>" class="btn btn-sm btn-outline-primary">Open Properties</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead><tr><th>Code</th><th>Property</th><th>Location</th><th>Pricing</th><th>Status</th><th>View</th></tr></thead>
                    <tbody>
                    <?php if (empty($properties)): ?><tr><td colspan="6" class="text-center text-muted py-3">No properties assigned.</td></tr>
                    <?php else: foreach ($properties as $p): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($p['property_code']) ?></td>
                            <td class="small"><?= esc($p['title']) ?></td>
                            <td class="small"><?= esc($p['location_name'] ?? '-') ?></td>
                            <td class="small">Rent: <?= format_inr($p['expected_rent']) ?></td>
                            <td><?= status_badge($p['status']) ?></td>
                            <td><a href="<?= base_url('properties/view/' . $p['id']) ?>" class="btn btn-xs btn-outline-primary py-0 px-2 small">360</a></td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="col-lg-5">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0">My Deals &amp; Pipeline</h6>
                <?php if (has_permission('deals.view')): ?><a href="<?= base_url('deals') ?>" class="small text-decoration-none">All My Deals</a><?php endif; ?>
            </div>
            <table class="table table-sm mb-0">
                <thead><tr><th>Deal</th><th>Customer</th><th>Amount</th><th>Stage</th></tr></thead>
                <tbody>
                <?php if (empty($dealsList)): ?><tr><td colspan="4" class="text-center text-muted py-3">No deals assigned yet.</td></tr>
                <?php else: foreach ($dealsList as $dl): ?>
                    <tr>
                        <td class="small fw-semibold"><?= esc($dl['deal_code']) ?></td>
                        <td class="small"><?= esc($dl['customer_name'] ?? '-') ?></td>
                        <td class="small"><?= format_inr_short($dl['deal_amount']) ?></td>
                        <td><?= status_badge($dl['stage']) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- My Performance, Recent Work Updates & Notifications -->
<div class="row g-3">
    <div class="col-lg-4" id="my-performance">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2"><i class="bi bi-speedometer text-success me-1"></i>My Personal Performance</h6>
            <div class="row g-2 text-center mb-2">
                <div class="col-4"><div class="bg-light rounded p-2"><div class="fw-bold fs-5"><?= $counts['completedTasks'] ?></div><div class="small text-muted">Tasks Done</div></div></div>
                <div class="col-4"><div class="bg-light rounded p-2"><div class="fw-bold fs-5"><?= $counts['myFollowupsDone'] ?></div><div class="small text-muted">Follow-ups</div></div></div>
                <div class="col-4"><div class="bg-light rounded p-2"><div class="fw-bold fs-5 text-success"><?= $counts['myConversions'] ?></div><div class="small text-muted">Conversions</div></div></div>
            </div>
            <div class="small text-muted">Completion Rate: <strong><?= $counts['completionRate'] ?>%</strong></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2">My Recent Work Updates</h6>
            <div class="list-group list-group-flush">
                <?php if (empty($recentUpdates)): ?><div class="text-muted small">No work updates logged yet.</div>
                <?php else: foreach ($recentUpdates as $ru): ?>
                    <div class="list-group-item px-0 py-1 small">
                        <strong><?= esc($ru['task_code']) ?></strong>: <?= esc($ru['comment']) ?>
                        <div class="text-muted" style="font-size:0.7rem;"><?= esc(date('d M H:i', strtotime($ru['created_at']))) ?></div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-4" id="my-notifications">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2"><i class="bi bi-bell text-primary me-1"></i>My Notifications</h6>
            <div class="list-group list-group-flush">
                <?php if (empty($notifications)): ?><div class="text-muted small">No notifications yet.</div>
                <?php else: foreach ($notifications as $nt): ?>
                    <div class="list-group-item px-0 py-1 small">
                        <div class="fw-semibold"><?= esc($nt['title']) ?></div>
                        <div class="text-muted text-truncate"><?= esc($nt['message']) ?></div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
