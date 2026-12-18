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
    <div class="col-6 col-md-4 col-xl-2"><?= view('components/kpi_card', ['label' => 'Overdue / Approvals', 'value' => $kpis['tasks_overdue'] . ' / ' . $kpis['pending_approvals'], 'icon' => 'bi-exclamation-diamond', 'color' => 'danger', 'sub' => 'Rev: ' . $kpis['pending_review_tasks'] . ' | Exp: ' . $kpis['pending_expenses'] . ' | CP: ' . $kpis['pending_comm_approvals']]) ?></div>
    <div class="col-6 col-md-4 col-xl-2"><?= view('components/kpi_card', ['label' => 'Inquiries & Deals', 'value' => $kpis['active_inquiries'] . ' / ' . $kpis['successful_deals'], 'icon' => 'bi-trophy', 'color' => 'success', 'sub' => 'Pending Deals: ' . $kpis['pending_deals']]) ?></div>
    <div class="col-6 col-md-4 col-xl-2"><?= view('components/kpi_card', ['label' => 'Verified Rev. / Exp.', 'value' => format_inr_short($kpis['total_revenue']), 'icon' => 'bi-currency-rupee', 'color' => 'success', 'sub' => 'Approved Exp: ' . format_inr_short($kpis['total_expenses'])]) ?></div>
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
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
                <div>
                    <h6 class="fw-bold mb-0">Verified Revenue vs Approved Expenses (INR)</h6>
                    <small class="text-muted" style="font-size:0.72rem;">Reconciled receipts &amp; approved expenses from MySQL<?= $charts['hasSpike'] ? ' &middot; Spike-adjusted scale active' : '' ?></small>
                </div>
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-outline-secondary <?= $charts['hasSpike'] ? 'active' : '' ?>" id="btnScaleLog" onclick="setRevScale('logarithmic')">Log (Spike-Safe)</button>
                    <button type="button" class="btn btn-outline-secondary <?= !$charts['hasSpike'] ? 'active' : '' ?>" id="btnScaleLin" onclick="setRevScale('linear')">Linear</button>
                </div>
            </div>
            <div style="height:260px;"><canvas id="revExpChart"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0">Inquiry Conversion Funnel</h6>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle small"><?= esc($funnelMeta['converted']) ?>/<?= esc($funnelMeta['total']) ?> Won (<?= esc($funnelMeta['rate']) ?>%)</span>
            </div>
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
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0">Staff Performance</h6>
                <a href="<?= base_url('admin/scorecard') ?>" class="small text-decoration-none">Scorecard</a>
            </div>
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
                <h6 class="fw-bold mb-0"><i class="bi bi-calendar-event text-warning me-1"></i>Agreement Expiry &amp; Reminder Status (60 Days)</h6>
                <a href="<?= base_url('agreements') ?>" class="small text-decoration-none">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead><tr><th>Agreement</th><th>Property / Tenant</th><th>Expiry</th><th>Reminders (60/45/30/15/7d)</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php if (empty($expiringAgreements)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-3">No upcoming expiries within 60 days.</td></tr>
                    <?php else: foreach ($expiringAgreements as $ag): ?>
                        <tr>
                            <td class="fw-semibold small"><?= esc($ag['agreement_code']) ?></td>
                            <td class="small"><strong><?= esc($ag['property_code']) ?></strong><div class="text-muted"><?= esc($ag['tenant_name'] ?? 'N/A') ?></div></td>
                            <td class="small text-nowrap"><?= esc($ag['end_date']) ?><div class="text-<?= $ag['days_left'] <= 15 ? 'danger fw-semibold' : 'muted' ?>"><?= $ag['days_left'] >= 0 ? ($ag['days_left'] . 'd left') : 'Expired' ?></div></td>
                            <td class="text-nowrap">
                                <?php foreach ([60, 45, 30, 15, 7] as $d):
                                    $sent = ! empty($ag["alert_{$d}_sent"]);
                                    $due  = ! $sent && $ag['days_left'] <= $d;
                                    $cls  = $sent ? 'bg-success-subtle text-success border-success-subtle' : ($due ? 'bg-warning-subtle text-warning border-warning-subtle' : 'bg-light text-muted border');
                                    $icon = $sent ? '✓' : ($due ? '!' : '');
                                ?>
                                    <span class="badge border <?= $cls ?> px-1" style="font-size:0.65rem;" title="<?= $sent ? "{$d}-day reminder sent" : ($due ? "{$d}-day reminder due" : "Scheduled at {$d} days") ?>"><?= $d ?>d<?= $icon ?></span>
                                <?php endforeach; ?>
                            </td>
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
                <h6 class="fw-bold mb-0"><i class="bi bi-check2-square text-primary me-1"></i>Pending, Overdue &amp; Escalated Tasks</h6>
                <a href="<?= base_url('tasks') ?>" class="small text-decoration-none">Manage All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead><tr><th>Task &amp; Details</th><th>Assignee / Deadline</th><th>Status &amp; History</th><th class="text-end">Action</th></tr></thead>
                    <tbody>
                    <?php if (empty($pendingTasks)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-3">All tasks are up to date.</td></tr>
                    <?php else: foreach ($pendingTasks as $tk): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold small"><?= esc($tk['task_code']) ?> <?= $tk['property_code'] ? '<span class="text-muted fw-normal">&middot; ' . esc($tk['property_code']) . '</span>' : '' ?></div>
                                <div class="small"><?= esc(mb_strimwidth($tk['title'], 0, 42, '...')) ?></div>
                                <?php if (! empty($tk['escalated_at'])): ?>
                                    <div class="text-danger" style="font-size:0.7rem;"><i class="bi bi-arrow-up-circle"></i> Escalated <?= esc(date('d M H:i', strtotime($tk['escalated_at']))) ?><?= $tk['escalated_to_name'] ? ' to ' . esc($tk['escalated_to_name']) : '' ?></div>
                                <?php elseif (! empty($tk['history'][0])): ?>
                                    <div class="text-muted" style="font-size:0.7rem;">Last: <?= esc(mb_strimwidth($tk['history'][0]['comment'], 0, 38, '...')) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="small">
                                <div><?= esc($tk['assignee_name']) ?></div>
                                <div class="<?= $tk['is_overdue'] ? 'text-danger fw-semibold' : 'text-muted' ?>"><?= esc(date('d M H:i', strtotime($tk['deadline']))) ?></div>
                            </td>
                            <td class="small">
                                <?= status_badge($tk['status']) ?>
                                <?php if (! empty($tk['review_status']) && $tk['review_status'] !== 'None'): ?>
                                    <div class="mt-1"><span class="badge bg-info-subtle text-info border border-info-subtle" style="font-size:0.65rem;"><?= esc($tk['review_status']) ?></span></div>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-xs btn-outline-primary py-0 px-2 small" onclick="openDashTaskModal(<?= (int)$tk['id'] ?>)">Review</button>
                            </td>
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
<!-- Dashboard Task Review & Escalation History Modal -->
<div class="modal fade" id="dashTaskModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header"><h6 class="modal-title fw-bold" id="dtmTitle">Task Details &amp; Escalation History</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div id="dtmInfo" class="bg-light border rounded p-2 small mb-3">Loading task details...</div>
                <form id="dashTaskReviewForm" class="mb-3">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Supervisor Action</label>
                            <select name="review_status" class="form-select form-select-sm">
                                <option value="Approved">Approve Task</option>
                                <option value="Revision Requested">Request Revision</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Feedback / Remarks</label>
                            <input type="text" name="admin_feedback" class="form-control form-control-sm" placeholder="Feedback to staff...">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-sm btn-navy w-100">Submit</button>
                        </div>
                    </div>
                </form>
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <h6 class="small fw-bold text-primary mb-0">Update &amp; Escalation History</h6>
                    <button type="button" class="btn btn-xs btn-outline-danger py-0 px-2 small" onclick="escalateFromDash()">Escalate Delayed Tasks</button>
                </div>
                <div id="dtmHistory" class="list-group list-group-flush" style="max-height:200px;overflow-y:auto;"></div>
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
async function openDashTaskModal(id) {
    document.getElementById('dashTaskReviewForm').setAttribute('action', 'api/tasks/' + id + '/review');
    document.getElementById('dtmInfo').innerHTML = 'Loading task details...';
    document.getElementById('dtmHistory').innerHTML = '';
    bootstrap.Modal.getOrCreateInstance('#dashTaskModal').show();
    try {
        const res = await BalajiERP.request('api/tasks/' + id);
        const t = res.data.task;
        document.getElementById('dtmTitle').textContent = t.task_code + ' — ' + t.title;
        document.getElementById('dtmInfo').innerHTML = `
            <div><strong>Assignee:</strong> ${BalajiERP.escapeHtml(t.assignee_name)} &middot; <strong>Priority:</strong> ${BalajiERP.escapeHtml(t.priority)} &middot; <strong>Status:</strong> ${BalajiERP.escapeHtml(t.status)} (${BalajiERP.escapeHtml(t.review_status || 'None')})</div>
            <div class="mt-1"><strong>Deadline:</strong> ${BalajiERP.escapeHtml(t.deadline)} ${t.escalated_at ? `&middot; <span class="text-danger">Escalated at ${BalajiERP.escapeHtml(t.escalated_at)}</span>` : ''}</div>
            <div class="mt-1"><strong>Instructions:</strong> ${BalajiERP.escapeHtml(t.description || '-')}</div>
            ${t.completion_proof_path ? `<div class="mt-1"><a href="${BalajiERP.url(t.completion_proof_path)}" target="_blank" class="badge bg-success-subtle text-success text-decoration-none"><i class="bi bi-paperclip"></i> View Uploaded Completion Proof</a></div>` : ''}
        `;
        const hist = res.data.updates || [];
        document.getElementById('dtmHistory').innerHTML = hist.length ? hist.map(h => `
            <div class="list-group-item px-0 py-1 small">
                <div class="d-flex justify-content-between">
                    <strong>${BalajiERP.escapeHtml(h.actor_name || 'System')} (${BalajiERP.escapeHtml(h.update_type)})</strong>
                    <span class="text-muted">${BalajiERP.escapeHtml(h.created_at)}</span>
                </div>
                <div>${BalajiERP.escapeHtml(h.comment)} ${h.old_status && h.new_status ? `<span class="text-muted">[${BalajiERP.escapeHtml(h.old_status)} &rarr; ${BalajiERP.escapeHtml(h.new_status)}]</span>` : ''}</div>
            </div>
        `).join('') : '<div class="text-muted small py-2">No status updates or escalations yet.</div>';
    } catch (e) { document.getElementById('dtmInfo').innerHTML = `<div class="text-danger">${BalajiERP.escapeHtml(e.message)}</div>`; }
}
async function escalateFromDash() {
    const res = await BalajiERP.request('api/tasks/escalate', { method: 'POST' });
    BalajiERP.toast(res.message); setTimeout(() => location.reload(), 600);
}
document.addEventListener('DOMContentLoaded', () => {
    BalajiERP.bindAjaxForm('#dashTaskReviewForm', () => location.reload());
});

const chartsData = <?= json_encode($charts) ?>;
const palette = ['#0f223d', '#2563eb', '#0ea5e9', '#10b981', '#f59e0b', '#ef4444', '#6366f1'];

let revScaleType = chartsData.hasSpike ? 'logarithmic' : 'linear';
function revDatasetValues(arr, scale) {
    return scale === 'logarithmic' ? arr.map(v => Number(v) > 0 ? Number(v) : null) : arr.map(v => Number(v || 0));
}
const revExpChart = new Chart(document.getElementById('revExpChart'), {
    type: 'bar',
    data: {
        labels: chartsData.months,
        datasets: [
            { label: 'Verified Revenue (Reconciled)', data: revDatasetValues(chartsData.revSeries, revScaleType), backgroundColor: '#0f223d', borderRadius: 4 },
            { label: 'Approved Expenses', data: revDatasetValues(chartsData.expSeries, revScaleType), backgroundColor: '#f59e0b', borderRadius: 4 }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                type: revScaleType,
                min: revScaleType === 'logarithmic' ? 1000 : 0,
                ticks: {
                    callback: function (v) {
                        if (revScaleType === 'logarithmic' && ![1000, 10000, 50000, 100000, 500000, 1000000, 5000000, 10000000].includes(Number(v))) return '';
                        return v >= 100000 ? '₹' + (v / 100000).toFixed(v >= 1000000 ? 0 : 1) + 'L' : '₹' + Number(v).toLocaleString('en-IN');
                    }
                }
            }
        },
        plugins: {
            legend: { position: 'bottom' },
            tooltip: {
                callbacks: {
                    label: function (ctx) {
                        const rawArr = ctx.datasetIndex === 0 ? chartsData.revSeries : chartsData.expSeries;
                        const val = Number(rawArr[ctx.dataIndex] || 0);
                        const idx = ctx.dataIndex;
                        const spikeNote = (ctx.datasetIndex === 0 && chartsData.spikeMonths && chartsData.spikeMonths[idx]) ? ' (Major Deal Spike)' : '';
                        return ctx.dataset.label + ': ₹' + val.toLocaleString('en-IN') + spikeNote;
                    }
                }
            }
        }
    }
});
function setRevScale(type) {
    revScaleType = type;
    revExpChart.data.datasets[0].data = revDatasetValues(chartsData.revSeries, type);
    revExpChart.data.datasets[1].data = revDatasetValues(chartsData.expSeries, type);
    revExpChart.options.scales.y.type = type;
    revExpChart.options.scales.y.min = type === 'logarithmic' ? 1000 : 0;
    revExpChart.update();
    document.getElementById('btnScaleLog').classList.toggle('active', type === 'logarithmic');
    document.getElementById('btnScaleLin').classList.toggle('active', type === 'linear');
}

new Chart(document.getElementById('funnelChart'), {
    type: 'bar',
    data: {
        labels: chartsData.funnel.map(x => `${x.label} (${x.total} · ${x.pct}%)`),
        datasets: [{ label: 'Inquiries', data: chartsData.funnel.map(x => Number(x.total)), backgroundColor: '#2563eb', borderRadius: 4 }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } },
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: function (ctx) {
                        const item = chartsData.funnel[ctx.dataIndex];
                        return `${item.total} inquiry(s) — ${item.pct}% of total`;
                    }
                }
            }
        }
    }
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
        datasets: [
            { label: 'Tasks Done', data: chartsData.staffPerf.map(x => Number(x.tasks_completed)), backgroundColor: '#10b981', borderRadius: 3 },
            { label: 'Overdue', data: chartsData.staffPerf.map(x => Number(x.tasks_overdue)), backgroundColor: '#ef4444', borderRadius: 3 },
            { label: 'Follow-ups', data: chartsData.staffPerf.map(x => Number(x.followups)), backgroundColor: '#2563eb', borderRadius: 3 },
            { label: 'Calls', data: chartsData.staffPerf.map(x => Number(x.calls)), backgroundColor: '#f59e0b', borderRadius: 3 },
            { label: 'Conversions', data: chartsData.staffPerf.map(x => Number(x.conversions)), backgroundColor: '#0f223d', borderRadius: 3 }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
        plugins: { legend: { position: 'bottom', labels: { boxWidth: 8, font: { size: 9 } } } }
    }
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
    options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }, plugins: { legend: { position: 'bottom', labels: { boxWidth: 10 } } } }
});
</script>
<?= $this->endSection() ?>
