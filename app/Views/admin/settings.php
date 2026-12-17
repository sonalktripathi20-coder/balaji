<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<?php
// Organize permissions by module => action => permission row for clean View/Add/Edit/Delete/Approve/Export grid
$permMatrix = [];
$extraPermsByMod = [];
$stdCols = [
    'View'    => ['view'],
    'Add'     => ['create', 'upload', 'record', 'log_call'],
    'Edit'    => ['edit', 'update', 'renew', 'assign', 'reconcile'],
    'Delete'  => ['delete', 'terminate'],
    'Approve' => ['approve', 'verify', 'kyc_verify', 'approve_commission', 'escalate', 'manage'],
    'Export'  => ['export', 'download'],
];
foreach ($permissions as $pm) {
    $mod = $pm['module'];
    $act = $pm['action'];
    $placed = false;
    foreach ($stdCols as $colName => $acts) {
        if (in_array($act, $acts, true)) {
            $permMatrix[$mod][$colName][] = $pm;
            $placed = true;
            break;
        }
    }
    if (! $placed) {
        $extraPermsByMod[$mod][] = $pm;
    }
}
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div class="small text-muted">12 Governance Modules: Dynamic role &amp; staff feature control, workflows, departments, automation &amp; security.</div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= base_url('admin/staff') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-people-fill me-1"></i>Staff Management</a>
        <a href="<?= base_url('admin/users') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-shield-lock me-1"></i>Role Matrix</a>
        <button type="button" class="btn btn-sm btn-outline-warning" onclick="runAutomationNow()"><i class="bi bi-magic me-1"></i>Run Reminders Now</button>
        <a href="<?= base_url('admin/backup') ?>" class="btn btn-sm btn-navy"><i class="bi bi-cloud-download me-1"></i>JSON Backup</a>
    </div>
</div>

<!-- 12-Section Quick Pills -->
<ul class="nav nav-pills nav-fill bg-white border rounded p-2 mb-3 gap-1 small" id="settingsTabs" role="tablist">
    <li class="nav-item"><button class="nav-link active py-1 px-2" data-bs-toggle="pill" data-bs-target="#tab-access">1-4. Roles, Modules &amp; Staff Access</button></li>
    <li class="nav-item"><button class="nav-link py-1 px-2" data-bs-toggle="pill" data-bs-target="#tab-depts">5. Departments</button></li>
    <li class="nav-item"><button class="nav-link py-1 px-2" data-bs-toggle="pill" data-bs-target="#tab-workflows">6-8. Workflows, Stages &amp; Tasks</button></li>
    <li class="nav-item"><button class="nav-link py-1 px-2" data-bs-toggle="pill" data-bs-target="#tab-reminders">9-10. Reminders, Alerts &amp; AI</button></li>
    <li class="nav-item"><button class="nav-link py-1 px-2" data-bs-toggle="pill" data-bs-target="#tab-company">11-12. Company, Finance &amp; Security</button></li>
</ul>

<div class="tab-content">
    <!-- SECTIONS 1, 2, 3, 4: ROLES, PERMISSIONS, MODULE TOGGLES, STAFF-WISE PERMISSIONS -->
    <div class="tab-pane fade show active" id="tab-access">
        <!-- 3. Global Feature Access Control (Module Activation / Deactivation) -->
        <div class="erp-card p-3 mb-3">
            <h6 class="fw-bold mb-1"><i class="bi bi-toggles text-primary me-1"></i>3. Feature Access Control (Global Module Toggles)</h6>
            <p class="small text-muted mb-2">Disabling a module removes it from all Staff, Operations &amp; Channel Partner dashboards and blocks routes on the backend.</p>
            <div class="row g-2">
                <?php foreach ($modules as $m): ?>
                    <div class="col-6 col-md-4 col-xl-3">
                        <div class="border rounded p-2 d-flex justify-content-between align-items-center bg-light">
                            <div>
                                <div class="fw-semibold small"><?= esc($m['name']) ?></div>
                                <span class="text-muted" style="font-size:0.7rem;"><?= esc($m['category']) ?></span>
                            </div>
                            <div class="form-check form-switch m-0">
                                <input class="form-check-input" type="checkbox" <?= $m['is_active'] ? 'checked' : '' ?> onchange="toggleModule(<?= (int)$m['id'] ?>)">
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- 4. Staff / User-Wise Dynamic Feature Assignment Matrix (View / Add / Edit / Delete / Approve / Export) -->
        <div class="erp-card p-3 mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <div>
                    <h6 class="fw-bold mb-0"><i class="bi bi-person-lock text-success me-1"></i>4. Staff-Wise &amp; Dynamic Feature Assignment (View / Add / Edit / Delete / Approve / Export)</h6>
                    <small class="text-muted">Assign exact modules and actions per employee (e.g. unlock Telecalling Desk or Invoices &amp; Payments for a specific Staff member).</small>
                </div>
            </div>
            <form id="userPermForm" action="api/admin/user-permissions/save">
                <div class="row g-2 align-items-center mb-3">
                    <div class="col-md-5">
                        <select name="user_id" id="permUserSelect" class="form-select form-select-sm" onchange="loadUserPermissions(this.value)">
                            <?php foreach ($staffUsers as $su): ?>
                                <option value="<?= (int)$su['id'] ?>"><?= esc($su['full_name'] . ' — ' . $su['role_name'] . ' (' . $su['email'] . ')') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-7 text-md-end d-flex flex-wrap justify-content-md-end gap-2">
                        <button type="button" class="btn btn-xs btn-outline-secondary py-1 px-2 small" onclick="toggleAllUserPerms(true)">Select All</button>
                        <button type="button" class="btn btn-xs btn-outline-secondary py-1 px-2 small" onclick="toggleAllUserPerms(false)">Clear All</button>
                        <button type="submit" class="btn btn-sm btn-navy"><i class="bi bi-check2-circle me-1"></i>Apply User Permissions</button>
                    </div>
                </div>
                <div class="table-responsive border rounded">
                    <table class="table table-sm table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Module</th>
                                <?php foreach (array_keys($stdCols) as $cn): ?>
                                    <th class="text-center"><?= esc($cn) ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($permMatrix as $modName => $cols): ?>
                            <tr>
                                <td class="fw-semibold small text-uppercase text-primary"><?= esc(str_replace('_', ' ', $modName)) ?></td>
                                <?php foreach (array_keys($stdCols) as $cn): ?>
                                    <td class="text-center">
                                        <?php if (! empty($cols[$cn])): foreach ($cols[$cn] as $pm): ?>
                                            <label class="d-inline-flex align-items-center gap-1 small me-1" title="<?= esc($pm['slug']) ?>">
                                                <input type="checkbox" class="form-check-input up-chk" name="permission_ids[]" value="<?= (int)$pm['id'] ?>">
                                                <span style="font-size:0.72rem;"><?= esc($pm['action']) ?></span>
                                            </label>
                                        <?php endforeach; else: ?><span class="text-muted small">-</span><?php endif; ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </form>
        </div>

        <!-- 1 & 2. Role Management & Permission Overview -->
        <div class="erp-card p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <h6 class="fw-bold mb-0"><i class="bi bi-shield-check text-info me-1"></i>1 &amp; 2. Role Management &amp; Permission Catalog</h6>
                    <small class="text-muted"><?= count($roles) ?> active system roles &middot; <?= count($permissions) ?> granular action permissions enforced via backend PermissionFilter.</small>
                </div>
                <a href="<?= base_url('admin/users') ?>" class="btn btn-sm btn-outline-primary">Edit Role Defaults Matrix</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Role Name</th><th>Slug</th><th>Default Landing Route</th><th>Description</th></tr></thead>
                    <tbody>
                    <?php foreach ($roles as $rl): ?>
                        <tr>
                            <td class="fw-semibold small"><?= esc($rl['name']) ?></td>
                            <td><code><?= esc($rl['slug']) ?></code></td>
                            <td class="small"><?= esc($rl['dashboard_route']) ?></td>
                            <td class="small text-muted"><?= esc($rl['description'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- SECTION 5: DEPARTMENT MANAGEMENT -->
    <div class="tab-pane fade" id="tab-depts">
        <div class="erp-card p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-bold mb-0">5. Department Management</h6>
                    <small class="text-muted">Manage internal departments assigned across Staff Management and scorecards.</small>
                </div>
                <button class="btn btn-sm btn-navy" data-bs-toggle="modal" data-bs-target="#deptModal"><i class="bi bi-plus-lg me-1"></i>Add Department</button>
            </div>
            <table class="table table-sm table-hover mb-0">
                <thead><tr><th>Code</th><th>Department Name</th><th>Description</th><th>Status</th><th class="text-end">Action</th></tr></thead>
                <tbody>
                <?php foreach ($departments as $dp): ?>
                    <tr>
                        <td class="fw-semibold small"><?= esc($dp['code']) ?></td>
                        <td class="fw-semibold"><?= esc($dp['name']) ?></td>
                        <td class="small text-muted"><?= esc($dp['description'] ?? '-') ?></td>
                        <td><?= $dp['is_active'] ? status_badge('Active') : status_badge('Inactive') ?></td>
                        <td class="text-end">
                            <button class="btn btn-xs btn-outline-warning py-0 px-2 small" onclick="toggleDept(<?= (int)$dp['id'] ?>)"><?= $dp['is_active'] ? 'Deactivate' : 'Activate' ?></button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- SECTIONS 6, 7, 8: WORKFLOW SETTINGS, INQUIRY STAGES, TASK SETTINGS & COMMISSION RULES -->
    <div class="tab-pane fade" id="tab-workflows">
        <!-- 7. Inquiry Stage Settings -->
        <div class="erp-card p-3 mb-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <h6 class="fw-bold mb-0">7. Inquiry Stage Configuration</h6>
                    <small class="text-muted">Configure dynamic Kanban stages, sort order &amp; customer consent gates.</small>
                </div>
                <button class="btn btn-sm btn-navy" data-bs-toggle="modal" data-bs-target="#stageModal"><i class="bi bi-plus-lg me-1"></i>Add Stage</button>
            </div>
            <table class="table table-sm mb-0">
                <thead><tr><th>Order</th><th>Stage Name</th><th>Slug</th><th>Consent Gate</th><th>Status</th><th class="text-end">Toggle</th></tr></thead>
                <tbody>
                <?php foreach ($stages as $sg): ?>
                    <tr>
                        <td><?= (int)$sg['sort_order'] ?></td>
                        <td class="fw-semibold"><?= esc($sg['name']) ?></td>
                        <td><code><?= esc($sg['slug']) ?></code></td>
                        <td><?= $sg['requires_consent'] ? '<span class="badge bg-info-subtle text-info">Requires Consent</span>' : '<span class="text-muted small">No</span>' ?></td>
                        <td><?= $sg['is_active'] ? status_badge('Active') : status_badge('Inactive') ?></td>
                        <td class="text-end"><button class="btn btn-xs btn-outline-secondary py-0 px-2 small" onclick="toggleStage(<?= (int)$sg['id'] ?>)"><?= $sg['is_active'] ? 'Disable' : 'Enable' ?></button></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- 6 & 8. Workflow Settings & Task Settings -->
        <form class="settings-ajax-form" action="api/admin/settings/save">
            <div class="erp-card p-3 mb-3">
                <h6 class="fw-bold mb-2">6 &amp; 8. Workflow &amp; Task Escalation Settings</h6>
                <div class="row g-3">
                    <?php foreach ($grouped['workflow'] ?? [] as $s): ?>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1"><?= esc(ucwords(str_replace('_', ' ', $s['setting_key']))) ?></label>
                            <input type="text" name="settings[<?= esc($s['setting_key']) ?>]" value="<?= esc($s['setting_value']) ?>" class="form-control form-control-sm">
                            <div class="text-muted" style="font-size:0.7rem;"><?= esc($s['description']) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-end mt-3"><button type="submit" class="btn btn-sm btn-navy">Save Workflow &amp; Task Rules</button></div>
            </div>
        </form>

        <!-- Channel Partner Commission Rules -->
        <div class="erp-card p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <h6 class="fw-bold mb-0"><i class="bi bi-calculator text-warning me-1"></i>Automated Channel Partner Commission Rules</h6>
                    <small class="text-muted">Applied automatically on Deal closure (duplicate-safe).</small>
                </div>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#commRuleModal"><i class="bi bi-plus-lg me-1"></i>Add Rule</button>
            </div>
            <table class="table table-sm mb-0">
                <thead><tr><th>Rule Name</th><th>Deal Type</th><th>Calculation</th><th>Min Deal</th><th>Eligibility</th><th>Release</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($commRules as $cr): ?>
                    <tr>
                        <td class="fw-semibold small"><?= esc($cr['name']) ?></td>
                        <td class="small"><?= esc($cr['deal_type']) ?></td>
                        <td class="small"><?= $cr['calc_type'] === 'percentage' ? esc($cr['rate_or_amount']) . '%' : format_inr($cr['rate_or_amount']) . ' Fixed' ?></td>
                        <td class="small"><?= format_inr($cr['min_deal_amount']) ?></td>
                        <td class="small"><?= esc($cr['eligibility_stage']) ?></td>
                        <td class="small"><?= esc($cr['release_condition']) ?></td>
                        <td><?= $cr['is_active'] ? status_badge('Active') : status_badge('Inactive') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- SECTIONS 9 & 10: REMINDER AUTOMATION, NOTIFICATIONS & EXTERNAL AI -->
    <div class="tab-pane fade" id="tab-reminders">
        <form class="settings-ajax-form" action="api/admin/settings/save">
            <div class="erp-card p-3 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold mb-0">9 &amp; 10. Reminder Automation, Channel Integrations &amp; External AI API</h6>
                    <button type="button" class="btn btn-sm btn-outline-warning" onclick="runAutomationNow()"><i class="bi bi-magic me-1"></i>Run Follow-up &amp; Expiry Automation</button>
                </div>
                <div class="row g-3">
                    <?php foreach ($grouped['notifications'] ?? [] as $s): ?>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1"><?= esc(ucwords(str_replace('_', ' ', $s['setting_key']))) ?></label>
                            <input type="<?= str_contains($s['setting_key'], 'key') ? 'password' : 'text' ?>" name="settings[<?= esc($s['setting_key']) ?>]" value="<?= esc($s['setting_value']) ?>" class="form-control form-control-sm">
                            <div class="text-muted" style="font-size:0.7rem;"><?= esc($s['description']) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-end mt-3"><button type="submit" class="btn btn-sm btn-navy">Save Notification &amp; AI Settings</button></div>
            </div>
        </form>

        <div class="erp-card p-3">
            <h6 class="fw-bold mb-2">Notification Templates (In-App, Email, SMS, WhatsApp)</h6>
            <?php foreach ($templates as $tpl): ?>
                <form class="tpl-form border rounded p-2 mb-2 bg-light" action="api/admin/templates/save">
                    <input type="hidden" name="id" value="<?= (int)$tpl['id'] ?>">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-3"><strong class="small"><?= esc($tpl['name']) ?></strong><div class="text-muted" style="font-size:0.7rem;"><?= esc($tpl['trigger_event']) ?></div></div>
                        <div class="col-md-2"><select name="channel" class="form-select form-select-sm"><?php foreach (['In-App','Email','SMS','WhatsApp'] as $ch): ?><option <?= $tpl['channel']===$ch?'selected':'' ?>><?= $ch ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-3"><input type="text" name="subject" value="<?= esc($tpl['subject']) ?>" class="form-control form-control-sm"></div>
                        <div class="col-md-3"><input type="text" name="body_template" value="<?= esc($tpl['body_template']) ?>" class="form-control form-control-sm"></div>
                        <div class="col-md-1 text-end"><input type="hidden" name="is_active" value="1"><button type="submit" class="btn btn-xs btn-navy py-1 px-2 small">Save</button></div>
                    </div>
                </form>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- SECTIONS 11 & 12: COMPANY PROFILE, FINANCIAL, SECURITY & SYSTEM SETTINGS -->
    <div class="tab-pane fade" id="tab-company">
        <form id="settingsForm" action="api/admin/settings/save">
            <div class="row g-3 mb-3">
                <?php foreach (['company', 'financial', 'security', 'system'] as $grp): if (! empty($grouped[$grp])): ?>
                    <div class="col-lg-6">
                        <div class="erp-card p-3 h-100">
                            <h6 class="fw-bold text-uppercase small text-primary mb-3"><?= esc($grp) ?> Settings</h6>
                            <?php foreach ($grouped[$grp] as $s): ?>
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold mb-1"><?= esc(ucwords(str_replace('_', ' ', $s['setting_key']))) ?></label>
                                    <input type="text" name="settings[<?= esc($s['setting_key']) ?>]" value="<?= esc($s['setting_value']) ?>" class="form-control form-control-sm">
                                    <div class="text-muted" style="font-size:0.7rem;"><?= esc($s['description']) ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; endforeach; ?>
            </div>
            <div class="text-end"><button type="submit" class="btn btn-navy px-4"><i class="bi bi-check2-circle me-1"></i>Save Company, Security &amp; System Settings</button></div>
        </form>
    </div>
</div>

<!-- Department Modal -->
<div class="modal fade" id="deptModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="deptForm" action="api/admin/departments/save">
            <div class="modal-header"><h6 class="modal-title fw-bold">Add Department</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label small fw-semibold">Department Name *</label><input type="text" name="name" class="form-control form-control-sm" required></div>
                <div class="mb-2"><label class="form-label small fw-semibold">Code (Optional)</label><input type="text" name="code" class="form-control form-control-sm" placeholder="e.g. DEPT-LEGAL"></div>
                <div class="mb-2"><label class="form-label small fw-semibold">Description</label><textarea name="description" class="form-control form-control-sm" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Save Department</button></div>
        </form>
    </div>
</div>

<!-- Stage Modal -->
<div class="modal fade" id="stageModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="stageForm" action="api/admin/stages/save">
            <div class="modal-header"><h6 class="modal-title fw-bold">Add Inquiry Stage</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label small fw-semibold">Stage Name *</label><input type="text" name="name" class="form-control form-control-sm" required></div>
                <div class="row g-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Sort Order</label><input type="number" name="sort_order" class="form-control form-control-sm" value="10"></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Badge Color</label><select name="color" class="form-select form-select-sm"><option>primary</option><option>info</option><option>warning</option><option>success</option><option>danger</option></select></div>
                </div>
                <div class="form-check mt-2"><input type="checkbox" name="requires_consent" value="1" class="form-check-input" id="st_consent"><label class="form-check-label small" for="st_consent">Require customer consent link</label></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Save Stage</button></div>
        </form>
    </div>
</div>

<!-- Commission Rule Modal -->
<div class="modal fade" id="commRuleModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="commRuleForm" action="api/admin/commission-rules/save">
            <div class="modal-header"><h6 class="modal-title fw-bold">Add Commission Rule</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label small fw-semibold">Rule Name *</label><input type="text" name="name" class="form-control form-control-sm" required></div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Deal Type</label><select name="deal_type" class="form-select form-select-sm"><option>All</option><option>Sale</option><option>Rent</option></select></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Calculation Type</label><select name="calc_type" class="form-select form-select-sm"><option value="percentage">Percentage (%)</option><option value="fixed">Fixed Amount (INR)</option></select></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Rate % or Fixed INR *</label><input type="number" step="0.01" name="rate_or_amount" class="form-control form-control-sm" value="1.50" required></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Min Deal Amount</label><input type="number" step="0.01" name="min_deal_amount" class="form-control form-control-sm" value="0"></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Eligibility Stage</label><select name="eligibility_stage" class="form-select form-select-sm"><option>Deal Successful</option><option>Successful</option></select></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Release Condition</label><select name="release_condition" class="form-select form-select-sm"><option>On Deal Closure</option><option>On Payment Realized</option></select></div>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Save Rule</button></div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
async function toggleModule(id) {
    try {
        const res = await BalajiERP.request('api/admin/modules/toggle/' + id, { method: 'POST' });
        BalajiERP.toast(res.message);
    } catch (e) { BalajiERP.toast(e.message, 'danger'); }
}
async function loadUserPermissions(uid) {
    if (!uid) return;
    const res = await BalajiERP.request('api/admin/user-permissions/' + uid);
    const eff = res.data?.effective_perms || [];
    document.querySelectorAll('.up-chk').forEach(chk => chk.checked = eff.includes(Number(chk.value)));
}
function toggleAllUserPerms(state) {
    document.querySelectorAll('.up-chk').forEach(chk => chk.checked = state);
}
async function toggleDept(id) {
    const res = await BalajiERP.request('api/admin/departments/toggle/' + id, { method: 'POST' });
    BalajiERP.toast(res.message); setTimeout(() => location.reload(), 500);
}
async function toggleStage(id) {
    const res = await BalajiERP.request('api/admin/stages/toggle/' + id, { method: 'POST' });
    BalajiERP.toast(res.message); setTimeout(() => location.reload(), 500);
}
async function runAutomationNow() {
    const res = await BalajiERP.request('api/smart/run-automation', { method: 'POST' });
    BalajiERP.toast(res.message);
}
document.addEventListener('DOMContentLoaded', () => {
    const sel = document.getElementById('permUserSelect');
    if (sel && sel.value) loadUserPermissions(sel.value);
    BalajiERP.bindAjaxForm('#userPermForm', () => {});
    BalajiERP.bindAjaxForm('#settingsForm', () => {});
    document.querySelectorAll('.settings-ajax-form').forEach(f => BalajiERP.bindAjaxForm(f, () => {}));
    BalajiERP.bindAjaxForm('#commRuleForm', () => location.reload());
    BalajiERP.bindAjaxForm('#deptForm', () => location.reload());
    BalajiERP.bindAjaxForm('#stageForm', () => location.reload());
    document.querySelectorAll('.tpl-form').forEach(f => BalajiERP.bindAjaxForm(f, () => {}));
});
</script>
<?= $this->endSection() ?>
