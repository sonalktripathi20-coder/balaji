<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="erp-card p-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <select id="taskStatusFilter" class="form-select form-select-sm" style="width:180px;">
        <option value="">All Status</option><option>Pending</option><option>In Progress</option><option>Completed</option><option>Overdue</option><option>Escalated</option>
    </select>
    <div class="d-flex gap-2">
        <?php if (in_array(user_role(), ['super_admin', 'operations'], true)): ?>
            <button class="btn btn-sm btn-outline-danger" onclick="runEscalation()"><i class="bi bi-exclamation-triangle me-1"></i>Check &amp; Escalate Overdue</button>
            <button class="btn btn-sm btn-navy" data-bs-toggle="modal" data-bs-target="#taskModal"><i class="bi bi-plus-lg me-1"></i>Assign Work to Staff</button>
        <?php else: ?>
            <button class="btn btn-sm btn-navy" data-bs-toggle="modal" data-bs-target="#taskModal"><i class="bi bi-plus-lg me-1"></i>Log Personal Task</button>
        <?php endif; ?>
    </div>
</div>

<div class="erp-card p-3">
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead><tr><th>Task Code</th><th>Title &amp; Property</th><th>Assignee</th><th>Priority</th><th>Deadline</th><th>Status &amp; Review</th><th>Proof</th><th class="text-end">Action</th></tr></thead>
            <tbody id="taskTbody"></tbody>
        </table>
    </div>
</div>

<!-- Assign / Create Task Modal -->
<div class="modal fade" id="taskModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="taskForm" action="api/tasks/save">
            <div class="modal-header"><h6 class="modal-title fw-bold">Assign New Task</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label small fw-semibold">Title *</label><input type="text" name="title" class="form-control form-control-sm" required></div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Assign To *</label>
                        <?php if (in_array(user_role(), ['super_admin', 'operations'], true)): ?>
                            <select name="assigned_to" class="form-select form-select-sm" required><?php foreach ($staffUsers as $u): ?><option value="<?= (int)$u['id'] ?>"><?= esc($u['full_name'] . ' (' . $u['role_name'] . ')') ?></option><?php endforeach; ?></select>
                        <?php else: ?>
                            <input type="hidden" name="assigned_to" value="<?= (int) ($authUser['id'] ?? 0) ?>">
                            <input type="text" class="form-control form-control-sm bg-light" value="<?= esc($authUser['full_name'] ?? 'Self') ?> (Self)" readonly>
                        <?php endif; ?>
                    </div>
                    <div class="col-6"><label class="form-label small fw-semibold">Priority</label><select name="priority" class="form-select form-select-sm"><option>Low</option><option selected>Medium</option><option>High</option><option>Urgent</option></select></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Deadline *</label><input type="datetime-local" name="deadline" class="form-control form-control-sm" value="<?= date('Y-m-d\TH:i', strtotime('+2 days')) ?>" required></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Property (Optional)</label><select name="property_id" class="form-select form-select-sm"><option value="">-- General --</option><?php foreach ($properties as $p): ?><option value="<?= (int)$p['id'] ?>"><?= esc($p['property_code']) ?></option><?php endforeach; ?></select></div>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Instructions / Description</label><textarea name="description" class="form-control form-control-sm" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Save Task</button></div>
        </form>
    </div>
</div>

<!-- Task Detail, Proof Upload & Status Update Modal -->
<div class="modal fade" id="taskUpdateModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header"><h6 class="modal-title fw-bold" id="tuModalTitle">Task Workspace &amp; History</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div id="tuDetailsBox" class="p-2 rounded bg-light border small mb-3">Loading instructions...</div>
                <form id="taskUpdateForm" enctype="multipart/form-data">
                    <div class="row g-2 mb-2">
                        <div class="col-md-4"><label class="form-label small fw-semibold">Update Status</label><select name="status" id="tu_status" class="form-select form-select-sm"><option>Pending</option><option>In Progress</option><option>Completed</option></select></div>
                        <div class="col-md-8"><label class="form-label small fw-semibold">Upload Proof / Document / Photo</label><input type="file" name="proof_file" class="form-control form-control-sm"></div>
                    </div>
                    <div class="mb-2"><label class="form-label small fw-semibold">Progress / Completion Report *</label><textarea name="comment" class="form-control form-control-sm" rows="2" required placeholder="Describe work completed or progress made..."></textarea></div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="submit_for_review" value="1" id="tu_submit_review" checked>
                        <label class="form-check-label small" for="tu_submit_review">Submit update / completion for Super Admin review</label>
                    </div>
                    <button type="submit" class="btn btn-sm btn-navy"><i class="bi bi-send me-1"></i>Save Update &amp; Upload Proof</button>
                </form>
                <hr>
                <h6 class="small fw-bold text-primary mb-2">Task Activity History &amp; Supervisor Feedback</h6>
                <div id="tuHistoryList" class="list-group list-group-flush" style="max-height:190px;overflow-y:auto;"></div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const isSupervisor = <?= in_array(user_role(), ['super_admin', 'operations'], true) ? 'true' : 'false' ?>;
async function loadTasks() {
    const st = document.getElementById('taskStatusFilter').value;
    const res = await BalajiERP.request('api/tasks?status=' + encodeURIComponent(st));
    const rows = res.data || [];
    document.getElementById('taskTbody').innerHTML = rows.length ? rows.map(t => `
        <tr>
            <td class="fw-semibold">${BalajiERP.escapeHtml(t.task_code)}</td>
            <td><div class="fw-semibold small">${BalajiERP.escapeHtml(t.title)}</div><small class="text-muted">${BalajiERP.escapeHtml(t.property_code || 'General')}</small></td>
            <td class="small">${BalajiERP.escapeHtml(t.assignee_name)}</td>
            <td><span class="badge bg-${t.priority==='Urgent'||t.priority==='High'?'danger':'info'}-subtle text-dark">${BalajiERP.escapeHtml(t.priority)}</span></td>
            <td class="small">${BalajiERP.escapeHtml(t.deadline)}</td>
            <td>
                <span class="badge bg-${t.status==='Completed'?'success':(t.status==='Escalated'||t.status==='Overdue'?'danger':'warning')}-subtle text-dark">${BalajiERP.escapeHtml(t.status)}</span>
                ${t.review_status && t.review_status !== 'None' ? `<div class="small text-muted">${BalajiERP.escapeHtml(t.review_status)}</div>` : ''}
            </td>
            <td class="small">${t.completion_proof_path ? `<a href="${BalajiERP.url(t.completion_proof_path)}" target="_blank" class="badge bg-success-subtle text-success text-decoration-none"><i class="bi bi-paperclip"></i> Proof</a>` : '-'}</td>
            <td class="text-end"><button class="btn btn-xs btn-outline-primary py-0 px-2 small" onclick="openUpdateTask(${t.id})">Open &amp; Update</button></td>
        </tr>`).join('') : '<tr><td colspan="8" class="text-center text-muted py-4">No tasks found.</td></tr>';
}
async function openUpdateTask(id) {
    document.getElementById('taskUpdateForm').setAttribute('action', 'api/tasks/' + id + '/status');
    document.getElementById('tuDetailsBox').innerHTML = 'Loading task instructions...';
    document.getElementById('tuHistoryList').innerHTML = '';
    bootstrap.Modal.getOrCreateInstance('#taskUpdateModal').show();
    try {
        const res = await BalajiERP.request('api/tasks/' + id);
        const t = res.data.task;
        document.getElementById('tuModalTitle').textContent = t.task_code + ' — ' + t.title;
        document.getElementById('tu_status').value = (t.status === 'Overdue' || t.status === 'Escalated') ? 'In Progress' : t.status;
        document.getElementById('tuDetailsBox').innerHTML = `
            <div><strong>Instructions:</strong> ${BalajiERP.escapeHtml(t.description || 'Follow standard property / CRM protocol.')}</div>
            <div class="mt-1"><strong>Assigned By:</strong> ${BalajiERP.escapeHtml(t.creator_name)} &middot; <strong>Deadline:</strong> ${BalajiERP.escapeHtml(t.deadline)} &middot; <strong>Review:</strong> ${BalajiERP.escapeHtml(t.review_status || 'None')}</div>
            ${t.admin_feedback ? `<div class="alert alert-warning py-1 px-2 mt-2 mb-0 small"><strong>Supervisor Feedback:</strong> ${BalajiERP.escapeHtml(t.admin_feedback)}</div>` : ''}
        `;
        const hist = res.data.updates || [];
        document.getElementById('tuHistoryList').innerHTML = hist.length ? hist.map(h => `
            <div class="list-group-item px-0 py-1 small">
                <div class="d-flex justify-content-between">
                    <strong>${BalajiERP.escapeHtml(h.actor_name)} (${BalajiERP.escapeHtml(h.update_type)})</strong>
                    <span class="text-muted">${BalajiERP.escapeHtml(h.created_at)}</span>
                </div>
                <div>${BalajiERP.escapeHtml(h.comment)} ${h.attachment_path ? `<a href="${BalajiERP.url(h.attachment_path)}" target="_blank" class="ms-2">[Attachment]</a>` : ''}</div>
            </div>
        `).join('') : '<div class="text-muted small">No updates recorded yet.</div>';
    } catch (e) { document.getElementById('tuDetailsBox').innerHTML = `<span class="text-danger">${BalajiERP.escapeHtml(e.message)}</span>`; }
}
async function runEscalation() {
    const res = await BalajiERP.request('api/tasks/escalate', { method: 'POST' });
    BalajiERP.toast(res.message); loadTasks();
}
document.addEventListener('DOMContentLoaded', () => {
    loadTasks();
    document.getElementById('taskStatusFilter').addEventListener('change', loadTasks);
    BalajiERP.bindAjaxForm('#taskForm', () => { bootstrap.Modal.getOrCreateInstance('#taskModal').hide(); loadTasks(); });
    BalajiERP.bindAjaxForm('#taskUpdateForm', () => { bootstrap.Modal.getOrCreateInstance('#taskUpdateModal').hide(); loadTasks(); });
});
</script>
<?= $this->endSection() ?>
