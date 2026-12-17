<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="small text-muted">Super Admin Staff Management, Zone/Department Mapping, RBAC &amp; Live Task Updates</div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('admin/scorecard') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-award me-1"></i>Performance Scorecard</a>
        <button class="btn btn-sm btn-navy" onclick="openUserModal()"><i class="bi bi-person-plus me-1"></i>Add Staff / User</button>
    </div>
</div>

<div class="erp-card p-3 mb-3">
    <h6 class="fw-bold mb-2">Staff &amp; User Directory</h6>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead><tr><th>Code</th><th>Name</th><th>Email &amp; Mobile</th><th>Role</th><th>Dept / Zone / Location</th><th>Last Login</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td class="fw-semibold"><?= esc($u['user_code']) ?></td>
                    <td><?= esc($u['full_name']) ?><div class="small text-muted"><?= esc($u['designation'] ?? '') ?></div></td>
                    <td class="small"><?= esc($u['email']) ?><div class="text-muted"><?= esc($u['mobile'] ?: '-') ?></div></td>
                    <td><span class="badge bg-navy"><?= esc($u['role_name']) ?></span></td>
                    <td class="small"><?= esc($u['department'] ?? '-') ?><div class="text-muted"><?= esc(trim(($u['zone_name'] ?? '') . ' / ' . ($u['location_name'] ?? ''), ' /') ?: '-') ?></div></td>
                    <td class="small"><?= esc($u['last_login_at'] ?: 'Never') ?></td>
                    <td><?= $u['is_active'] ? status_badge('Active') : status_badge('Inactive') ?></td>
                    <td class="text-end text-nowrap">
                        <button class="btn btn-xs btn-outline-primary py-0 px-2 small" onclick='editUser(<?= json_encode($u) ?>)'>Edit</button>
                        <?php if ((int)$u['id'] !== (int)$authUser['id']): ?>
                            <button class="btn btn-xs btn-outline-warning py-0 px-2 small" onclick="toggleUser(<?= (int)$u['id'] ?>)"><?= $u['is_active'] ? 'Deactivate' : 'Activate' ?></button>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-7">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2">Role-Wise Permission Matrix</h6>
            <form id="rbacForm" action="<?= base_url('api/admin/rbac/save') ?>">
                <div class="mb-2 d-flex gap-2 align-items-center">
                    <label class="small fw-semibold">Select Role:</label>
                    <select name="role_id" id="rbacRoleSelect" class="form-select form-select-sm" style="width:220px;" onchange="syncRoleCheckboxes()">
                        <?php foreach ($roles as $r): if ($r['slug'] !== 'super_admin'): ?>
                            <option value="<?= (int)$r['id'] ?>"><?= esc($r['name']) ?></option>
                        <?php endif; endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-sm btn-navy ms-auto">Save Role Permissions</button>
                </div>
                <div class="row g-1 border rounded p-2 bg-light" style="max-height:280px;overflow-y:auto;">
                    <?php foreach ($perms as $pm): ?>
                        <div class="col-6 col-md-4">
                            <label class="form-check-label small"><input type="checkbox" class="form-check-input rbac-chk" name="permission_ids[]" value="<?= (int)$pm['id'] ?>"> <?= esc($pm['slug']) ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2">Live Staff Task Updates &amp; Work History</h6>
            <div class="list-group list-group-flush" style="max-height:300px;overflow-y:auto;">
                <?php foreach ($recentTaskUpdates as $tu): ?>
                    <div class="list-group-item px-0 py-2 small">
                        <div class="d-flex justify-content-between">
                            <strong><?= esc($tu['task_code']) ?> &middot; <?= esc($tu['user_name']) ?></strong>
                            <span class="text-muted"><?= esc(date('d M H:i', strtotime($tu['created_at']))) ?></span>
                        </div>
                        <div class="text-muted"><?= esc($tu['comment']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<div class="erp-card p-3">
    <h6 class="fw-bold mb-2">Recent Login History</h6>
    <div class="table-responsive" style="max-height:240px;overflow-y:auto;">
        <table class="table table-sm mb-0">
            <thead><tr><th>Email</th><th>Role</th><th>IP</th><th>Status</th><th>Time</th></tr></thead>
            <tbody>
            <?php foreach ($loginHistories as $lh): ?>
                <tr>
                    <td class="small"><?= esc($lh['email']) ?></td>
                    <td class="small"><?= esc($lh['role_slug'] ?? '-') ?></td>
                    <td class="small text-muted"><?= esc($lh['ip_address']) ?></td>
                    <td><?= status_badge($lh['status']) ?></td>
                    <td class="small"><?= esc(date('d M H:i', strtotime($lh['created_at']))) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form class="modal-content" id="userForm" action="<?= base_url('api/admin/users/save') ?>">
            <div class="modal-header"><h6 class="modal-title fw-bold" id="userModalTitle">Add Staff / User</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="id" id="u_id">
                <div class="row g-2">
                    <div class="col-md-6"><label class="form-label small fw-semibold">Full Name *</label><input type="text" name="full_name" id="u_name" class="form-control form-control-sm" required></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Email *</label><input type="email" name="email" id="u_email" class="form-control form-control-sm" required></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Mobile</label><input type="text" name="mobile" id="u_mobile" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Role *</label>
                        <select name="role_id" id="u_role" class="form-select form-select-sm"><?php foreach ($roles as $r): ?><option value="<?= (int)$r['id'] ?>"><?= esc($r['name']) ?></option><?php endforeach; ?></select>
                    </div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Department</label><input type="text" name="department" id="u_dept" class="form-control form-control-sm" value="Sales &amp; Leasing"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Designation</label><input type="text" name="designation" id="u_desig" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Zone</label>
                        <select name="zone_id" id="u_zone" class="form-select form-select-sm"><option value="">-- All Zones --</option><?php foreach ($zones as $z): ?><option value="<?= (int)$z['id'] ?>"><?= esc($z['name']) ?></option><?php endforeach; ?></select>
                    </div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Location</label>
                        <select name="location_id" id="u_loc" class="form-select form-select-sm"><option value="">-- All Locations --</option><?php foreach ($locations as $l): ?><option value="<?= (int)$l['id'] ?>"><?= esc($l['name']) ?></option><?php endforeach; ?></select>
                    </div>
                    <div class="col-md-12"><label class="form-label small fw-semibold">Password (leave blank on edit to keep existing)</label><input type="password" name="password" id="u_pwd" class="form-control form-control-sm" placeholder="Min 8 characters"></div>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Save User</button></div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const rolePermMap = <?= json_encode($rolePermMap) ?>;
function syncRoleCheckboxes() {
    const rid = document.getElementById('rbacRoleSelect').value;
    const allowed = rolePermMap[rid] || [];
    document.querySelectorAll('.rbac-chk').forEach(chk => chk.checked = allowed.includes(Number(chk.value)));
}
function openUserModal() {
    document.getElementById('userForm').reset();
    document.getElementById('u_id').value = '';
    document.getElementById('userModalTitle').textContent = 'Add Staff / User';
    bootstrap.Modal.getOrCreateInstance('#userModal').show();
}
function editUser(u) {
    document.getElementById('u_id').value = u.id;
    document.getElementById('u_name').value = u.full_name;
    document.getElementById('u_email').value = u.email;
    document.getElementById('u_mobile').value = u.mobile || '';
    document.getElementById('u_role').value = u.role_id;
    document.getElementById('u_dept').value = u.department || '';
    document.getElementById('u_desig').value = u.designation || '';
    document.getElementById('u_zone').value = u.zone_id || '';
    document.getElementById('u_loc').value = u.location_id || '';
    document.getElementById('u_pwd').value = '';
    document.getElementById('userModalTitle').textContent = 'Edit / Reset Password: ' + u.full_name;
    bootstrap.Modal.getOrCreateInstance('#userModal').show();
}
async function toggleUser(id) {
    const res = await BalajiERP.request('api/admin/users/toggle/' + id, { method: 'POST' });
    BalajiERP.toast(res.message); setTimeout(() => location.reload(), 600);
}
document.addEventListener('DOMContentLoaded', () => {
    syncRoleCheckboxes();
    BalajiERP.bindAjaxForm('#userForm', () => location.reload());
    BalajiERP.bindAjaxForm('#rbacForm', () => BalajiERP.toast('RBAC matrix saved.'));
});
</script>
<?= $this->endSection() ?>
