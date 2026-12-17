<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div class="small text-muted">Super Admin Staff Directory, Task Assignment, Proof Monitoring, Instructions &amp; Activity History</div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= base_url('admin/scorecard') ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-award me-1"></i>Performance Scorecard</a>
        <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#announceModal"><i class="bi bi-megaphone me-1"></i>Send Instruction</button>
        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#assignTaskModal"><i class="bi bi-check2-square me-1"></i>Assign Task</button>
        <button class="btn btn-sm btn-navy" onclick="openStaffModal()"><i class="bi bi-person-plus me-1"></i>Add Staff Member</button>
    </div>
</div>

<!-- Staff Directory & Productivity Summary -->
<div class="erp-card p-3 mb-3">
    <h6 class="fw-bold mb-2">Staff Directory, Department / Zone Assignment &amp; Workload</h6>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead>
                <tr>
                    <th>Staff</th><th>Role / Designation</th><th>Department</th><th>Zone / Location</th>
                    <th>Pending</th><th>Done</th><th>Overdue</th><th>Status</th><th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($staffRows as $s): ?>
                <tr>
                    <td>
                        <div class="fw-semibold"><?= esc($s['full_name']) ?> <small class="text-muted">(<?= esc($s['staff_code'] ?: $s['user_code']) ?>)</small></div>
                        <div class="small text-muted"><?= esc($s['email']) ?> &middot; <?= esc($s['mobile'] ?: '-') ?></div>
                    </td>
                    <td class="small"><span class="badge bg-navy"><?= esc($s['role_name']) ?></span><div class="text-muted mt-1"><?= esc($s['designation'] ?: '-') ?></div></td>
                    <td class="small"><?= esc($s['department'] ?: 'Sales & Leasing') ?></td>
                    <td class="small"><?= esc(trim(($s['zone_name'] ?? '') . ' / ' . ($s['location_name'] ?? ''), ' /') ?: 'All Zones') ?></td>
                    <td><span class="badge bg-warning-subtle text-dark"><?= (int)$s['tasks_pending'] ?></span></td>
                    <td><span class="badge bg-success-subtle text-success"><?= (int)$s['tasks_completed'] ?></span></td>
                    <td><span class="badge bg-<?= $s['tasks_overdue'] > 0 ? 'danger' : 'secondary' ?>-subtle text-<?= $s['tasks_overdue'] > 0 ? 'danger' : 'secondary' ?>"><?= (int)$s['tasks_overdue'] ?></span></td>
                    <td><?= $s['is_active'] ? status_badge('Active') : status_badge('Inactive') ?></td>
                    <td class="text-end text-nowrap">
                        <button class="btn btn-xs btn-outline-info py-0 px-2 small" onclick="viewStaffHistory(<?= (int)$s['id'] ?>)">History</button>
                        <button class="btn btn-xs btn-outline-primary py-0 px-2 small" onclick='editStaff(<?= json_encode($s) ?>)'>Edit</button>
                        <button class="btn btn-xs btn-outline-warning py-0 px-2 small" onclick="toggleStaffStatus(<?= (int)$s['id'] ?>)"><?= $s['is_active'] ? 'Deactivate' : 'Activate' ?></button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Task Monitoring & Proof Review + Announcements -->
<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0">Task Progress, Submitted Proof &amp; Review</h6>
                <button class="btn btn-xs btn-outline-danger py-1 px-2 small" onclick="escalateDelayed()"><i class="bi bi-exclamation-triangle me-1"></i>Escalate Delayed Tasks</button>
            </div>
            <div class="table-responsive" style="max-height:360px;overflow-y:auto;">
                <table class="table table-sm table-hover mb-0">
                    <thead><tr><th>Task</th><th>Assignee</th><th>Priority / Due</th><th>Status / Review</th><th>Proof</th><th class="text-end">Review</th></tr></thead>
                    <tbody>
                    <?php foreach ($tasks as $tk): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold small"><?= esc($tk['task_code']) ?> &middot; <?= esc($tk['title']) ?></div>
                                <small class="text-muted"><?= esc($tk['property_code'] ? "Prop: {$tk['property_code']}" : 'General') ?></small>
                            </td>
                            <td class="small"><?= esc($tk['assignee_name']) ?></td>
                            <td class="small"><?= status_badge($tk['priority']) ?><div class="text-muted"><?= esc(date('d M H:i', strtotime($tk['deadline']))) ?></div></td>
                            <td class="small"><?= status_badge($tk['status']) ?><div class="text-muted mt-1"><?= esc($tk['review_status'] ?? 'None') ?></div></td>
                            <td class="small">
                                <?php if (! empty($tk['completion_proof_path'])): ?>
                                    <a href="<?= base_url($tk['completion_proof_path']) ?>" target="_blank" class="btn btn-xs btn-outline-success py-0 px-2 small"><i class="bi bi-file-earmark-check"></i> View Proof</a>
                                <?php else: ?><span class="text-muted">-</span><?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <button class="btn btn-xs btn-outline-primary py-0 px-2 small" onclick="openReviewModal(<?= (int)$tk['id'] ?>, '<?= esc($tk['task_code']) ?>')">Review</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="erp-card p-3 mb-3">
            <h6 class="fw-bold mb-2">Recent Instructions &amp; Announcements</h6>
            <div class="list-group list-group-flush" style="max-height:170px;overflow-y:auto;">
                <?php if (empty($announcements)): ?><div class="text-muted small">No announcements sent yet.</div>
                <?php else: foreach ($announcements as $an): ?>
                    <div class="list-group-item px-0 py-2 small">
                        <div class="d-flex justify-content-between">
                            <strong><?= esc($an['title']) ?></strong>
                            <span class="badge bg-<?= $an['priority']==='Urgent'?'danger':($an['priority']==='High'?'warning':'secondary') ?>-subtle text-dark"><?= esc($an['priority']) ?></span>
                        </div>
                        <div class="text-muted"><?= esc($an['message']) ?></div>
                        <div style="font-size:0.7rem;" class="text-primary">To: <?= esc($an['target_name'] ?: 'All Staff') ?> &middot; <?= esc(date('d M H:i', strtotime($an['created_at']))) ?></div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>

        <div class="erp-card p-3">
            <h6 class="fw-bold mb-2">Submitted Task Updates</h6>
            <div class="list-group list-group-flush" style="max-height:170px;overflow-y:auto;">
                <?php foreach ($taskUpdates as $tu): ?>
                    <div class="list-group-item px-0 py-2 small">
                        <div class="d-flex justify-content-between">
                            <strong><?= esc($tu['staff_name']) ?> &middot; <?= esc($tu['task_code']) ?></strong>
                            <span class="text-muted"><?= esc(date('d M H:i', strtotime($tu['created_at']))) ?></span>
                        </div>
                        <div class="text-muted"><?= esc($tu['comment']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Staff Modal -->
<div class="modal fade" id="staffModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form class="modal-content" id="staffForm" action="api/admin/users/save">
            <div class="modal-header"><h6 class="modal-title fw-bold" id="staffModalTitle">Add Staff Member</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="id" id="st_id">
                <div class="row g-2">
                    <div class="col-md-6"><label class="form-label small fw-semibold">Full Name *</label><input type="text" name="full_name" id="st_name" class="form-control form-control-sm" required></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Email *</label><input type="email" name="email" id="st_email" class="form-control form-control-sm" required></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Mobile</label><input type="text" name="mobile" id="st_mobile" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Role *</label>
                        <select name="role_id" id="st_role" class="form-select form-select-sm"><?php foreach ($roles as $r): ?><option value="<?= (int)$r['id'] ?>"><?= esc($r['name']) ?></option><?php endforeach; ?></select>
                    </div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Department</label>
                        <select name="department" id="st_dept" class="form-select form-select-sm"><?php foreach ($departments as $d): ?><option value="<?= esc($d['name']) ?>"><?= esc($d['name']) ?></option><?php endforeach; ?></select>
                    </div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Designation</label><input type="text" name="designation" id="st_desig" class="form-control form-control-sm" placeholder="e.g. Senior Advisor"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Assigned Zone</label>
                        <select name="zone_id" id="st_zone" class="form-select form-select-sm"><option value="">-- All Zones --</option><?php foreach ($zones as $z): ?><option value="<?= (int)$z['id'] ?>"><?= esc($z['name']) ?></option><?php endforeach; ?></select>
                    </div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Assigned Location</label>
                        <select name="location_id" id="st_loc" class="form-select form-select-sm"><option value="">-- All Locations --</option><?php foreach ($locations as $l): ?><option value="<?= (int)$l['id'] ?>"><?= esc($l['name']) ?></option><?php endforeach; ?></select>
                    </div>
                    <div class="col-12"><label class="form-label small fw-semibold">Password (leave blank on edit)</label><input type="password" name="password" id="st_pwd" class="form-control form-control-sm" placeholder="Min 8 characters"></div>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Save Staff Account</button></div>
        </form>
    </div>
</div>

<!-- Assign Task Modal -->
<div class="modal fade" id="assignTaskModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="adminAssignTaskForm" action="api/tasks/save">
            <div class="modal-header"><h6 class="modal-title fw-bold">Assign Task to Staff</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label small fw-semibold">Task Title *</label><input type="text" name="title" class="form-control form-control-sm" required></div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Staff Member *</label>
                        <select name="assigned_to" class="form-select form-select-sm" required><?php foreach ($staffRows as $sr): ?><option value="<?= (int)$sr['id'] ?>"><?= esc($sr['full_name']) ?></option><?php endforeach; ?></select>
                    </div>
                    <div class="col-6"><label class="form-label small fw-semibold">Priority</label>
                        <select name="priority" class="form-select form-select-sm"><option>Low</option><option selected>Medium</option><option>High</option><option>Urgent</option></select>
                    </div>
                    <div class="col-6"><label class="form-label small fw-semibold">Deadline *</label><input type="datetime-local" name="deadline" class="form-control form-control-sm" value="<?= date('Y-m-d\TH:i', strtotime('+2 days')) ?>" required></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Linked Property</label>
                        <select name="property_id" class="form-select form-select-sm"><option value="">-- General --</option><?php foreach ($properties as $p): ?><option value="<?= (int)$p['id'] ?>"><?= esc($p['property_code']) ?></option><?php endforeach; ?></select>
                    </div>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Instructions</label><textarea name="description" class="form-control form-control-sm" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Assign Task</button></div>
        </form>
    </div>
</div>

<!-- Send Announcement Modal -->
<div class="modal fade" id="announceModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="announceForm" action="api/admin/staff/announce">
            <div class="modal-header"><h6 class="modal-title fw-bold">Send Staff Instruction / Announcement</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label small fw-semibold">Target Recipient</label>
                    <select name="target_user_id" class="form-select form-select-sm"><option value="">Broadcast to All Staff</option><?php foreach ($staffRows as $sr): ?><option value="<?= (int)$sr['id'] ?>"><?= esc($sr['full_name']) ?></option><?php endforeach; ?></select>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-8"><label class="form-label small fw-semibold">Subject *</label><input type="text" name="title" class="form-control form-control-sm" required></div>
                    <div class="col-4"><label class="form-label small fw-semibold">Priority</label><select name="priority" class="form-select form-select-sm"><option>Normal</option><option>High</option><option>Urgent</option></select></div>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Instructions / Message *</label><textarea name="message" class="form-control form-control-sm" rows="3" required></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Send Instruction</button></div>
        </form>
    </div>
</div>

<!-- Task Review Modal -->
<div class="modal fade" id="reviewTaskModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="reviewTaskForm">
            <div class="modal-header"><h6 class="modal-title fw-bold" id="reviewModalTitle">Review Staff Task</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label small fw-semibold">Review Decision</label>
                    <select name="review_status" class="form-select form-select-sm"><option value="Approved">Approve Completion</option><option value="Revision Requested">Request Revision</option></select>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Supervisor Feedback</label><textarea name="admin_feedback" class="form-control form-control-sm" rows="2" placeholder="Feedback visible to staff member..."></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Submit Review</button></div>
        </form>
    </div>
</div>

<!-- Staff History Modal -->
<div class="modal fade" id="staffHistoryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header"><h6 class="modal-title fw-bold" id="histTitle">Staff Activity History</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body" id="histBody">Loading...</div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function openStaffModal() {
    document.getElementById('staffForm').reset();
    document.getElementById('st_id').value = '';
    document.getElementById('staffModalTitle').textContent = 'Add Staff Member';
    bootstrap.Modal.getOrCreateInstance('#staffModal').show();
}
function editStaff(s) {
    document.getElementById('st_id').value = s.id;
    document.getElementById('st_name').value = s.full_name;
    document.getElementById('st_email').value = s.email;
    document.getElementById('st_mobile').value = s.mobile || '';
    document.getElementById('st_role').value = s.role_id;
    document.getElementById('st_dept').value = s.department || 'Sales & Leasing';
    document.getElementById('st_desig').value = s.designation || '';
    document.getElementById('st_zone').value = s.zone_id || '';
    document.getElementById('st_loc').value = s.location_id || '';
    document.getElementById('st_pwd').value = '';
    document.getElementById('staffModalTitle').textContent = 'Edit Staff: ' + s.full_name;
    bootstrap.Modal.getOrCreateInstance('#staffModal').show();
}
async function toggleStaffStatus(id) {
    const res = await BalajiERP.request('api/admin/users/toggle/' + id, { method: 'POST' });
    BalajiERP.toast(res.message); setTimeout(() => location.reload(), 500);
}
async function escalateDelayed() {
    const res = await BalajiERP.request('api/tasks/escalate', { method: 'POST' });
    BalajiERP.toast(res.message); setTimeout(() => location.reload(), 600);
}
function openReviewModal(id, code) {
    document.getElementById('reviewTaskForm').setAttribute('action', 'api/tasks/' + id + '/review');
    document.getElementById('reviewModalTitle').textContent = 'Review Task ' + code;
    bootstrap.Modal.getOrCreateInstance('#reviewTaskModal').show();
}
async function viewStaffHistory(uid) {
    document.getElementById('histBody').innerHTML = 'Loading activity history...';
    bootstrap.Modal.getOrCreateInstance('#staffHistoryModal').show();
    try {
        const res = await BalajiERP.request('api/admin/staff/history/' + uid);
        const u = res.data.user;
        document.getElementById('histTitle').textContent = 'Activity History — ' + u.full_name;
        const updates = (res.data.task_updates || []).map(x => `<li class="list-group-item small py-1"><strong>${BalajiERP.escapeHtml(x.task_code)}</strong>: ${BalajiERP.escapeHtml(x.comment)} <span class="text-muted">(${BalajiERP.escapeHtml(x.created_at)})</span></li>`).join('') || '<li class="list-group-item small text-muted">No task updates yet.</li>';
        const audits = (res.data.audits || []).map(a => `<li class="list-group-item small py-1"><span class="badge bg-light text-dark border">${BalajiERP.escapeHtml(a.action)}</span> ${BalajiERP.escapeHtml(a.description)} <span class="text-muted">(${BalajiERP.escapeHtml(a.created_at)})</span></li>`).join('') || '<li class="list-group-item small text-muted">No audit logs yet.</li>';
        document.getElementById('histBody').innerHTML = `<h6 class="small fw-bold text-primary">Task Updates</h6><ul class="list-group mb-3">${updates}</ul><h6 class="small fw-bold text-primary">System Actions</h6><ul class="list-group">${audits}</ul>`;
    } catch (e) { document.getElementById('histBody').innerHTML = `<div class="text-danger">${BalajiERP.escapeHtml(e.message)}</div>`; }
}
document.addEventListener('DOMContentLoaded', () => {
    BalajiERP.bindAjaxForm('#staffForm', () => location.reload());
    BalajiERP.bindAjaxForm('#adminAssignTaskForm', () => location.reload());
    BalajiERP.bindAjaxForm('#announceForm', () => location.reload());
    BalajiERP.bindAjaxForm('#reviewTaskForm', () => location.reload());
});
</script>
<?= $this->endSection() ?>
