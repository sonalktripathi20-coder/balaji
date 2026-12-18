<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<!-- Personal Staff KPI Strip (Employee-scoped MySQL data only) -->
<div class="row g-3 mb-3">
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Pending & Overdue Tasks', 'value' => ($counts['pendingTasks'] + $counts['upcomingTasks'] + $counts['overdueTasks']), 'icon' => 'bi-list-check', 'color' => 'warning', 'sub' => 'Overdue: ' . $counts['overdueTasks'] . ' | Upcoming: ' . $counts['upcomingTasks']]) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'My Assigned Properties', 'value' => $counts['myProperties'], 'icon' => 'bi-building', 'color' => 'primary']) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'My Active Leads', 'value' => $counts['myLeads'], 'icon' => 'bi-funnel', 'color' => 'info', 'sub' => 'Deals: ' . $counts['myDeals'] . ' (' . $counts['dealsClosed'] . ' Won)']) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Task Completion', 'value' => $counts['completionRate'] . '%', 'icon' => 'bi-award', 'color' => 'success', 'sub' => $counts['completedTasks'] . ' / ' . $counts['totalTasks'] . ' completed']) ?></div>
</div>

<!-- AI Assistance: Daily Work Summary, Follow-up Suggestions & Lead Priority Recommendations -->
<div class="erp-card p-3 mb-3 border-start border-4 border-info">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
        <h6 class="fw-bold mb-0"><i class="bi bi-stars text-info me-1"></i>Smart Work Assistant &amp; Daily Summary</h6>
        <span class="badge bg-info-subtle text-info border border-info-subtle small"><?= esc($aiDailySummary['mode']) ?></span>
    </div>
    <div class="alert alert-light border py-2 px-3 small mb-2">
        <strong>Today&apos;s Brief:</strong> <?= esc($aiDailySummary['headline']) ?>
        <span class="text-muted ms-2">(Due Today: <strong><?= $aiDailySummary['tasks_due_today'] ?></strong> &middot; Calls Today: <strong><?= $aiDailySummary['calls_today'] ?></strong> &middot; Visits Today: <strong><?= $aiDailySummary['visits_today'] ?></strong> &middot; Unread Alerts: <strong><?= $aiDailySummary['unread_alerts'] ?></strong>)</span>
    </div>
    <div class="row g-2">
        <div class="col-md-6">
            <div class="small fw-semibold text-muted mb-1"><i class="bi bi-clock-history me-1"></i>Follow-up Suggestions</div>
            <?php if (empty($aiFollowups)): ?>
                <div class="small text-muted bg-light rounded p-2">All active leads have timely follow-ups scheduled.</div>
            <?php else: foreach ($aiFollowups as $af): ?>
                <div class="d-flex justify-content-between align-items-center bg-light border rounded px-2 py-1 mb-1 small">
                    <div><strong><?= esc($af['title']) ?></strong><div class="text-muted" style="font-size:0.74rem;"><?= esc($af['reason']) ?></div></div>
                    <button type="button" class="btn btn-xs btn-outline-primary py-0 px-2 text-nowrap ms-2" onclick="openLeadFollowupModal(<?= (int)$af['lead_id'] ?>, '<?= esc($af['title']) ?>')"><?= esc($af['action']) ?></button>
                </div>
            <?php endforeach; endif; ?>
        </div>
        <div class="col-md-6">
            <div class="small fw-semibold text-muted mb-1"><i class="bi bi-lightning-charge me-1"></i>Lead Priority Recommendations</div>
            <?php if (empty($aiPriorities)): ?>
                <div class="small text-muted bg-light rounded p-2">Lead priorities are aligned with customer readiness.</div>
            <?php else: foreach ($aiPriorities as $ap): ?>
                <div class="d-flex justify-content-between align-items-center bg-light border rounded px-2 py-1 mb-1 small">
                    <div><strong><?= esc($ap['title']) ?></strong> <span class="badge bg-warning-subtle text-dark ms-1"><?= esc($ap['recommended']) ?></span><div class="text-muted" style="font-size:0.74rem;"><?= esc($ap['reason']) ?></div></div>
                    <?php if ($ap['recommended'] === 'Hot'): ?>
                        <button type="button" class="btn btn-xs btn-outline-danger py-0 px-2 text-nowrap ms-2" onclick="quickSetPriority(<?= (int)$ap['lead_id'] ?>, 'Hot')">Set Hot</button>
                    <?php else: ?>
                        <button type="button" class="btn btn-xs btn-outline-success py-0 px-2 text-nowrap ms-2" onclick="openSiteVisitModal(<?= (int)$ap['lead_id'] ?>, '<?= esc($ap['title']) ?>')">Site Visit</button>
                    <?php endif; ?>
                </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</div>

<!-- Important Admin Announcements -->
<?php if (! empty($announcements)): ?>
<div class="erp-card p-3 mb-3 border-start border-4 border-primary">
    <h6 class="fw-bold mb-2"><i class="bi bi-megaphone text-primary me-1"></i>Important Admin Announcements</h6>
    <div class="row g-2">
        <?php foreach ($announcements as $an): ?>
            <div class="col-md-6">
                <div class="bg-light border rounded p-2 small">
                    <div class="d-flex justify-content-between">
                        <strong><?= esc($an['title']) ?></strong>
                        <span class="badge bg-<?= $an['priority']==='Urgent'?'danger':($an['priority']==='High'?'warning':'secondary') ?>-subtle text-dark"><?= esc($an['priority']) ?></span>
                    </div>
                    <div class="text-muted mt-1"><?= esc($an['message']) ?></div>
                    <div class="text-muted mt-1" style="font-size:0.68rem;">From: <?= esc($an['sender_name'] ?: 'Super Admin') ?> &middot; <?= esc(date('d M H:i', strtotime($an['created_at']))) ?></div>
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

<!-- 1. TASK MANAGEMENT & 2. LEAD MANAGEMENT -->
<div class="row g-3 mb-3">
    <!-- Task Management -->
    <div class="col-lg-6">
        <div class="erp-card p-3 h-100">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-check2-square text-warning me-1"></i>My Tasks (Upcoming, Pending &amp; Overdue)</h6>
                <div class="d-flex gap-1 align-items-center">
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-secondary active" onclick="filterStaffTasks('all', this)">All (<?= count($allMyTasks) ?>)</button>
                        <button type="button" class="btn btn-outline-danger" onclick="filterStaffTasks('overdue', this)">Overdue (<?= $counts['overdueTasks'] ?>)</button>
                        <button type="button" class="btn btn-outline-warning" onclick="filterStaffTasks('pending', this)">Due Now (<?= $counts['pendingTasks'] ?>)</button>
                        <button type="button" class="btn btn-outline-info" onclick="filterStaffTasks('upcoming', this)">Upcoming (<?= $counts['upcomingTasks'] ?>)</button>
                    </div>
                    <a href="<?= base_url('tasks') ?>" class="btn btn-sm btn-navy ms-1">Tasks</a>
                </div>
            </div>
            <div class="list-group list-group-flush" style="max-height:360px;overflow-y:auto;">
                <?php if (empty($allMyTasks)): ?>
                    <div class="text-muted small py-3 text-center">No tasks assigned to you yet.</div>
                <?php else: foreach ($allMyTasks as $t): ?>
                    <div class="list-group-item px-0 py-2 staff-task-row" data-bucket="<?= esc($t['bucket']) ?>">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <div class="fw-semibold small">
                                    <?= esc($t['task_code']) ?> &middot; <?= esc($t['title']) ?>
                                    <?= $t['property_code'] ? '<span class="badge bg-light text-dark border ms-1">' . esc($t['property_code']) . '</span>' : '' ?>
                                </div>
                                <small class="text-<?= $t['is_overdue'] ? 'danger fw-semibold' : 'muted' ?>">
                                    Due: <?= esc(date('d M Y H:i', strtotime($t['deadline']))) ?> &middot;
                                    Priority: <strong><?= esc($t['priority']) ?></strong>
                                    <?= ! empty($t['review_status']) && $t['review_status'] !== 'None' ? ' &middot; Review: ' . esc($t['review_status']) : '' ?>
                                </small>
                                <?php if (! empty($t['admin_feedback'])): ?>
                                    <div class="text-danger small mt-1"><i class="bi bi-chat-square-quote me-1"></i>Admin Feedback: <?= esc($t['admin_feedback']) ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="text-end text-nowrap">
                                <?= status_badge($t['status']) ?>
                                <div class="mt-1 d-flex gap-1 justify-content-end">
                                    <button type="button" class="btn btn-xs btn-outline-primary py-0 px-2 small" onclick="openStaffTaskModal(<?= (int)$t['id'] ?>)">Complete / History</button>
                                    <?php if ($t['status'] !== 'Completed'): ?>
                                        <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-2 small" onclick="openReassignModal(<?= (int)$t['id'] ?>, '<?= esc($t['task_code']) ?>')">Reassign</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>

    <!-- Lead Management -->
    <div class="col-lg-6">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-funnel text-primary me-1"></i>My Leads &amp; Client Actions</h6>
                <?php if (has_permission('leads.view')): ?><a href="<?= base_url('leads') ?>" class="btn btn-sm btn-outline-primary">Full CRM</a><?php endif; ?>
            </div>
            <div class="table-responsive" style="max-height:240px;overflow-y:auto;">
                <table class="table table-sm table-hover mb-0 align-middle">
                    <thead><tr><th>Lead / Contact</th><th>Stage &amp; Priority</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                    <?php if (empty($leads)): ?>
                        <tr><td colspan="3" class="text-center text-muted py-3">No leads assigned yet.</td></tr>
                    <?php else: foreach ($leads as $l):
                        $waNum = preg_replace('/\D+/', '', (string) $l['mobile']);
                        if (strlen($waNum) === 10) { $waNum = '91' . $waNum; }
                    ?>
                        <tr>
                            <td>
                                <div class="fw-semibold small"><?= esc($l['lead_code']) ?> &middot; <?= esc($l['customer_name']) ?></div>
                                <div class="text-muted small"><?= esc($l['mobile']) ?><?= $l['property_code'] ? ' &middot; ' . esc($l['property_code']) : '' ?></div>
                            </td>
                            <td class="small">
                                <div><?= status_badge($l['stage_name'] ?? 'New Lead') ?> <?= status_badge($l['priority']) ?></div>
                                <div class="text-muted" style="font-size:0.7rem;">Status: <?= esc($l['status']) ?></div>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="tel:<?= esc($l['mobile']) ?>" class="btn btn-xs btn-outline-primary py-0 px-1 small" title="Call & Log" onclick="openLeadFollowupModal(<?= (int)$l['id'] ?>, '<?= esc($l['customer_name']) ?>', 'Call')"><i class="bi bi-telephone"></i></a>
                                <a href="https://wa.me/<?= esc($waNum) ?>" target="_blank" class="btn btn-xs btn-outline-success py-0 px-1 small" title="WhatsApp & Log" onclick="openLeadFollowupModal(<?= (int)$l['id'] ?>, '<?= esc($l['customer_name']) ?>', 'WhatsApp')"><i class="bi bi-whatsapp"></i></a>
                                <button type="button" class="btn btn-xs btn-outline-info py-0 px-1 small" title="Schedule Site Visit" onclick="openSiteVisitModal(<?= (int)$l['id'] ?>, '<?= esc($l['customer_name']) ?>', <?= (int)($l['preferred_property_id'] ?? 0) ?>)"><i class="bi bi-geo-alt"></i></button>
                                <button type="button" class="btn btn-xs btn-outline-warning py-0 px-1 small" title="Update Stage / Status" onclick='openLeadStatusModal(<?= (int)$l['id'] ?>, <?= (int)$l['stage_id'] ?>, "<?= esc($l['priority']) ?>", "<?= esc($l['status']) ?>", "<?= esc($l['lead_code']) ?>")'><i class="bi bi-pencil"></i></button>
                                <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-1 small" title="Interaction History" onclick="openLeadHistoryModal(<?= (int)$l['id'] ?>)"><i class="bi bi-clock-history"></i></button>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
            <h6 class="small fw-bold text-muted mt-3 mb-1">Scheduled Customer Follow-ups</h6>
            <div class="list-group list-group-flush" style="max-height:110px;overflow-y:auto;">
                <?php if (empty($followups)): ?><div class="text-muted small">No pending follow-ups.</div>
                <?php else: foreach ($followups as $f): ?>
                    <div class="list-group-item px-0 py-1 d-flex justify-content-between small">
                        <span><strong><?= esc($f['lead_code']) ?></strong> (<?= esc($f['followup_type']) ?>) - <?= esc($f['customer_name']) ?></span>
                        <span class="text-<?= strtotime($f['scheduled_at']) < time() ? 'danger fw-semibold' : 'primary' ?>"><?= esc(date('d M H:i', strtotime($f['scheduled_at']))) ?></span>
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
                <h6 class="fw-bold mb-0">My Assigned &amp; Added Properties</h6>
                <a href="<?= base_url('properties') ?>" class="btn btn-sm btn-outline-primary">Manage Properties</a>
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

<!-- 3. STAFF PERFORMANCE, RECENT WORK UPDATES & 4. NOTIFICATIONS -->
<div class="row g-3">
    <div class="col-lg-5" id="my-performance">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-speedometer text-success me-1"></i>My Performance &amp; Monthly Targets</h6>
                <span class="badge bg-success-subtle text-success border border-success-subtle small">Conv: <?= $counts['conversionRate'] ?>%</span>
            </div>
            <div class="row g-2 text-center mb-3">
                <div class="col-3"><div class="bg-light rounded p-2"><div class="fw-bold fs-5"><?= $counts['callsMade'] ?></div><div class="text-muted" style="font-size:0.72rem;">Calls Made</div></div></div>
                <div class="col-3"><div class="bg-light rounded p-2"><div class="fw-bold fs-5"><?= $counts['followupsDone'] ?></div><div class="text-muted" style="font-size:0.72rem;">Follow-ups</div></div></div>
                <div class="col-3"><div class="bg-light rounded p-2"><div class="fw-bold fs-5"><?= $counts['visitsConducted'] ?></div><div class="text-muted" style="font-size:0.72rem;">Site Visits</div></div></div>
                <div class="col-3"><div class="bg-light rounded p-2"><div class="fw-bold fs-5 text-success"><?= $counts['dealsClosed'] ?></div><div class="text-muted" style="font-size:0.72rem;">Deals Won</div></div></div>
            </div>
            <div class="small mb-2">
                <div class="d-flex justify-content-between">
                    <span>Monthly Deals Target (<?= date('M Y') ?>)</span>
                    <strong><?= $counts['dealsClosedMonth'] ?> / <?= $counts['targetDeals'] ?> (<?= $counts['dealsTargetPct'] ?>%)</strong>
                </div>
                <div class="progress mt-1" style="height:7px;"><div class="progress-bar bg-success" style="width:<?= $counts['dealsTargetPct'] ?>%"></div></div>
            </div>
            <div class="small">
                <div class="d-flex justify-content-between">
                    <span>Monthly Calls &amp; Follow-ups Target</span>
                    <strong><?= $counts['achievedCalls'] ?> / <?= $counts['targetCalls'] ?> (<?= $counts['callsTargetPct'] ?>%)</strong>
                </div>
                <div class="progress mt-1" style="height:7px;"><div class="progress-bar bg-primary" style="width:<?= $counts['callsTargetPct'] ?>%"></div></div>
            </div>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2">My Task Work History</h6>
            <div class="list-group list-group-flush" style="max-height:220px;overflow-y:auto;">
                <?php if (empty($recentUpdates)): ?><div class="text-muted small">No work updates logged yet.</div>
                <?php else: foreach ($recentUpdates as $ru): ?>
                    <div class="list-group-item px-0 py-1 small">
                        <strong><?= esc($ru['task_code']) ?></strong> <span class="badge bg-light text-dark border"><?= esc($ru['update_type']) ?></span>
                        <div class="text-muted"><?= esc($ru['comment']) ?></div>
                        <div class="text-muted" style="font-size:0.68rem;"><?= esc(date('d M H:i', strtotime($ru['created_at']))) ?></div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4" id="my-notifications">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-bell text-primary me-1"></i>Notifications (<?= $counts['unreadNotifs'] ?> unread)</h6>
                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none small" onclick="markAllNotifs()">Mark all read</button>
            </div>
            <div class="d-flex flex-wrap gap-1 mb-2">
                <?php foreach (['All', 'Unread', 'Task', 'Warning', 'Alert', 'Info'] as $cat): ?>
                    <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-2 small <?= $cat==='All'?'active':'' ?>" onclick="filterNotifs('<?= $cat ?>', this)"><?= $cat ?></button>
                <?php endforeach; ?>
            </div>
            <div class="list-group list-group-flush" style="max-height:190px;overflow-y:auto;">
                <?php if (empty($notifications)): ?><div class="text-muted small">No notifications yet.</div>
                <?php else: foreach ($notifications as $nt): ?>
                    <div class="list-group-item px-0 py-1 small staff-notif-item <?= !$nt['is_read'] ? 'bg-primary bg-opacity-10 px-1 rounded' : '' ?>" data-type="<?= esc($nt['type']) ?>" data-read="<?= (int)$nt['is_read'] ?>">
                        <div class="d-flex justify-content-between align-items-start gap-1">
                            <div>
                                <span class="badge bg-secondary-subtle text-dark" style="font-size:0.62rem;"><?= esc($nt['type']) ?></span>
                                <strong><?= esc($nt['title']) ?></strong>
                                <div class="text-muted" style="font-size:0.74rem;"><?= esc($nt['message']) ?></div>
                            </div>
                            <?php if (!$nt['is_read']): ?>
                                <button type="button" class="btn btn-xs btn-outline-primary py-0 px-1" style="font-size:0.68rem;" onclick="markOneNotif(<?= (int)$nt['id'] ?>, this)">Read</button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Task Complete / Proof Upload / History Modal -->
<div class="modal fade" id="staffTaskModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header"><h6 class="modal-title fw-bold" id="stmTitle">Task Details &amp; Completion</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div id="stmInfo" class="bg-light border rounded p-2 small mb-3">Loading task...</div>
                <form id="staffTaskForm" enctype="multipart/form-data">
                    <div class="row g-2 mb-2">
                        <div class="col-md-4"><label class="form-label small fw-semibold">Status</label><select name="status" id="stmStatus" class="form-select form-select-sm"><option>Pending</option><option>In Progress</option><option>Completed</option></select></div>
                        <div class="col-md-8"><label class="form-label small fw-semibold">Completion Proof (Image/PDF)</label><input type="file" name="proof_file" class="form-control form-control-sm"></div>
                    </div>
                    <div class="mb-2"><label class="form-label small fw-semibold">Progress / Completion Notes *</label><textarea name="comment" class="form-control form-control-sm" rows="2" required></textarea></div>
                    <input type="hidden" name="submit_for_review" value="1">
                    <button type="submit" class="btn btn-sm btn-navy">Save Update &amp; Submit for Review</button>
                </form>
                <hr>
                <h6 class="small fw-bold text-primary">Task Update &amp; Feedback History</h6>
                <div id="stmHistory" class="list-group list-group-flush" style="max-height:170px;overflow-y:auto;"></div>
            </div>
        </div>
    </div>
</div>

<!-- Task Reassignment Request Modal -->
<div class="modal fade" id="reassignModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="reassignForm">
            <div class="modal-header"><h6 class="modal-title fw-bold" id="rmTitle">Request Task Reassignment</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label small fw-semibold">Suggested Colleague (Optional)</label>
                    <select name="preferred_staff_id" class="form-select form-select-sm"><option value="">-- Let Super Admin Decide --</option><?php foreach ($colleagues as $col): ?><option value="<?= (int)$col['id'] ?>"><?= esc($col['full_name']) ?></option><?php endforeach; ?></select>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Reason for Reassignment *</label><textarea name="reason" class="form-control form-control-sm" rows="2" required placeholder="Explain workload conflict, zone change or specialization needed..."></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Send Request to Super Admin</button></div>
        </form>
    </div>
</div>

<!-- Lead Follow-up / Call / WhatsApp Log Modal -->
<div class="modal fade" id="leadFollowupModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="leadFollowupForm">
            <div class="modal-header"><h6 class="modal-title fw-bold" id="lfuTitle">Log Interaction / Schedule Follow-up</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Channel</label><select name="followup_type" id="lfuType" class="form-select form-select-sm"><option>Call</option><option>WhatsApp</option><option>Email</option><option>SMS</option><option>Meeting</option></select></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Status</label><select name="status" class="form-select form-select-sm"><option value="Pending">Schedule Pending</option><option value="Completed">Completed Now</option></select></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Follow-up Date &amp; Time *</label><input type="datetime-local" name="scheduled_at" class="form-control form-control-sm" value="<?= date('Y-m-d\TH:i', strtotime('+1 day')) ?>" required></div>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Outcome / Notes *</label><textarea name="notes" class="form-control form-control-sm" rows="2" required></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Save Follow-up</button></div>
        </form>
    </div>
</div>

<!-- Site Visit Scheduling Modal -->
<div class="modal fade" id="siteVisitModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="siteVisitForm">
            <div class="modal-header"><h6 class="modal-title fw-bold" id="svTitle">Schedule Property Site Visit</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label small fw-semibold">Property *</label>
                    <select name="property_id" id="svProp" class="form-select form-select-sm" required><?php foreach ($visitProperties as $vp): ?><option value="<?= (int)$vp['id'] ?>"><?= esc($vp['property_code'] . ' - ' . $vp['title']) ?></option><?php endforeach; ?></select>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Visit Date &amp; Time *</label><input type="datetime-local" name="scheduled_at" class="form-control form-control-sm" value="<?= date('Y-m-d\TH:i', strtotime('+1 day')) ?>" required></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Status</label><select name="status" class="form-select form-select-sm"><option>Scheduled</option><option>Completed</option></select></div>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Visit Notes / Feedback</label><textarea name="feedback" class="form-control form-control-sm" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Save Site Visit</button></div>
        </form>
    </div>
</div>

<!-- Lead Stage / Status Quick Update Modal -->
<div class="modal fade" id="leadStatusModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <form class="modal-content" id="leadStatusForm">
            <div class="modal-header"><h6 class="modal-title fw-bold" id="lsTitle">Update Lead</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label small fw-semibold">Stage</label>
                    <select name="stage_id" id="lsStage" class="form-select form-select-sm"><?php foreach ($stages as $sg): ?><option value="<?= (int)$sg['id'] ?>"><?= esc($sg['name']) ?></option><?php endforeach; ?></select>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Priority</label>
                    <select name="priority" id="lsPriority" class="form-select form-select-sm"><option>Hot</option><option>Warm</option><option>Cold</option></select>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Status</label>
                    <select name="status" id="lsStatus" class="form-select form-select-sm"><option>Active</option><option>On Hold</option><option>Converted</option><option>Lost</option></select>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Update Lead</button></div>
        </form>
    </div>
</div>

<!-- Customer Interaction History Modal -->
<div class="modal fade" id="leadHistoryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header"><h6 class="modal-title fw-bold" id="lhTitle">Customer Interaction History</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body small" id="lhBody">Loading interaction timeline...</div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function filterStaffTasks(bucket, btn) {
    btn.closest('.btn-group').querySelectorAll('button').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.staff-task-row').forEach(el => {
        el.style.display = (bucket === 'all' || el.dataset.bucket === bucket) ? '' : 'none';
    });
}
function filterNotifs(cat, btn) {
    btn.parentElement.querySelectorAll('button').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.staff-notif-item').forEach(el => {
        if (cat === 'All') el.style.display = '';
        else if (cat === 'Unread') el.style.display = el.dataset.read === '0' ? '' : 'none';
        else el.style.display = el.dataset.type === cat ? '' : 'none';
    });
}
async function markOneNotif(id, btn) {
    const res = await BalajiERP.request('api/notifications/' + id + '/read', { method: 'POST' });
    BalajiERP.toast(res.message);
    const item = btn.closest('.staff-notif-item');
    item.dataset.read = '1';
    item.classList.remove('bg-primary', 'bg-opacity-10');
    btn.remove();
}
async function markAllNotifs() {
    await BalajiERP.request('api/notifications/mark-read', { method: 'POST' });
    location.reload();
}
async function openStaffTaskModal(id) {
    document.getElementById('staffTaskForm').setAttribute('action', 'api/tasks/' + id + '/status');
    document.getElementById('stmInfo').innerHTML = 'Loading task details...';
    document.getElementById('stmHistory').innerHTML = '';
    bootstrap.Modal.getOrCreateInstance('#staffTaskModal').show();
    const res = await BalajiERP.request('api/tasks/' + id);
    const t = res.data.task;
    document.getElementById('stmTitle').textContent = t.task_code + ' — ' + t.title;
    document.getElementById('stmStatus').value = (t.status === 'Overdue' || t.status === 'Escalated') ? 'In Progress' : t.status;
    document.getElementById('stmInfo').innerHTML = `
        <div><strong>Priority:</strong> ${BalajiERP.escapeHtml(t.priority)} &middot; <strong>Deadline:</strong> ${BalajiERP.escapeHtml(t.deadline)}</div>
        <div class="mt-1"><strong>Instructions:</strong> ${BalajiERP.escapeHtml(t.description || '-')}</div>
        ${t.admin_feedback ? `<div class="alert alert-warning py-1 px-2 mt-2 mb-0 small"><strong>Admin Feedback:</strong> ${BalajiERP.escapeHtml(t.admin_feedback)}</div>` : ''}
    `;
    const hist = res.data.updates || [];
    document.getElementById('stmHistory').innerHTML = hist.length ? hist.map(h => `
        <div class="list-group-item px-0 py-1 small"><strong>${BalajiERP.escapeHtml(h.actor_name)} (${BalajiERP.escapeHtml(h.update_type)})</strong>: ${BalajiERP.escapeHtml(h.comment)} <span class="text-muted">(${BalajiERP.escapeHtml(h.created_at)})</span></div>
    `).join('') : '<div class="text-muted small">No updates yet.</div>';
}
function openReassignModal(id, code) {
    document.getElementById('reassignForm').reset();
    document.getElementById('reassignForm').setAttribute('action', 'api/tasks/' + id + '/request-reassign');
    document.getElementById('rmTitle').textContent = 'Request Reassignment — ' + code;
    bootstrap.Modal.getOrCreateInstance('#reassignModal').show();
}
function openLeadFollowupModal(id, name, channel = 'Call') {
    document.getElementById('leadFollowupForm').setAttribute('action', 'api/leads/' + id + '/followup');
    document.getElementById('lfuTitle').textContent = 'Follow-up — ' + name;
    document.getElementById('lfuType').value = channel;
    bootstrap.Modal.getOrCreateInstance('#leadFollowupModal').show();
}
function openSiteVisitModal(id, name, propId = 0) {
    document.getElementById('siteVisitForm').setAttribute('action', 'api/leads/' + id + '/site-visit');
    document.getElementById('svTitle').textContent = 'Schedule Site Visit — ' + name;
    if (propId) document.getElementById('svProp').value = propId;
    bootstrap.Modal.getOrCreateInstance('#siteVisitModal').show();
}
function openLeadStatusModal(id, stageId, priority, status, code) {
    document.getElementById('leadStatusForm').setAttribute('action', 'api/leads/' + id + '/quick-update');
    document.getElementById('lsTitle').textContent = 'Update Lead ' + code;
    document.getElementById('lsStage').value = stageId;
    document.getElementById('lsPriority').value = priority;
    document.getElementById('lsStatus').value = status;
    bootstrap.Modal.getOrCreateInstance('#leadStatusModal').show();
}
async function quickSetPriority(leadId, priority) {
    const fd = new FormData(); fd.append('priority', priority);
    const res = await BalajiERP.request('api/leads/' + leadId + '/quick-update', { method: 'POST', body: fd });
    BalajiERP.toast(res.message); setTimeout(() => location.reload(), 500);
}
async function openLeadHistoryModal(id) {
    document.getElementById('lhBody').innerHTML = 'Loading interaction timeline...';
    bootstrap.Modal.getOrCreateInstance('#leadHistoryModal').show();
    try {
        const res = await BalajiERP.request('api/leads/' + id + '/history');
        const ld = res.data.lead;
        document.getElementById('lhTitle').textContent = ld.lead_code + ' — ' + ld.customer_name;
        const fu = (res.data.followups || []).map(x => `<li class="list-group-item py-1"><strong>${BalajiERP.escapeHtml(x.followup_type)} (${BalajiERP.escapeHtml(x.status)})</strong>: ${BalajiERP.escapeHtml(x.notes || '-')} <span class="text-muted">(${BalajiERP.escapeHtml(x.scheduled_at)})</span></li>`).join('') || '<li class="list-group-item text-muted">No follow-ups logged.</li>';
        const cl = (res.data.calls || []).map(x => `<li class="list-group-item py-1"><strong>${BalajiERP.escapeHtml(x.outcome)}</strong>: ${BalajiERP.escapeHtml(x.notes || '-')} <span class="text-muted">(${BalajiERP.escapeHtml(x.called_at)})</span></li>`).join('') || '<li class="list-group-item text-muted">No calls logged.</li>';
        const sv = (res.data.visits || []).map(x => `<li class="list-group-item py-1"><strong>${BalajiERP.escapeHtml(x.property_code || '-')} (${BalajiERP.escapeHtml(x.status)})</strong>: ${BalajiERP.escapeHtml(x.feedback || '-')} <span class="text-muted">(${BalajiERP.escapeHtml(x.scheduled_at)})</span></li>`).join('') || '<li class="list-group-item text-muted">No site visits logged.</li>';
        document.getElementById('lhBody').innerHTML = `<h6>Follow-ups</h6><ul class="list-group mb-2">${fu}</ul><h6>Call Logs</h6><ul class="list-group mb-2">${cl}</ul><h6>Site Visits</h6><ul class="list-group">${sv}</ul>`;
    } catch (e) { document.getElementById('lhBody').innerHTML = `<div class="text-danger">${BalajiERP.escapeHtml(e.message)}</div>`; }
}
document.addEventListener('DOMContentLoaded', () => {
    BalajiERP.bindAjaxForm('#staffTaskForm', () => location.reload());
    BalajiERP.bindAjaxForm('#reassignForm', () => { bootstrap.Modal.getOrCreateInstance('#reassignModal').hide(); });
    BalajiERP.bindAjaxForm('#leadFollowupForm', () => location.reload());
    BalajiERP.bindAjaxForm('#siteVisitForm', () => location.reload());
    BalajiERP.bindAjaxForm('#leadStatusForm', () => location.reload());
});
</script>
<?= $this->endSection() ?>
