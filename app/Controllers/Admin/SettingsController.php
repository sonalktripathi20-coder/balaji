<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class SettingsController extends BaseController
{
    public function staffManagement()
    {
        $db = $this->db;
        $staffRows = $db->table('users u')
            ->select('u.*, r.name as role_name, r.slug as role_slug, sp.staff_code, sp.department, sp.designation, sp.zone_id, sp.location_id, sp.kyc_status, z.name as zone_name, l.name as location_name')
            ->join('roles r', 'r.id = u.role_id')
            ->join('staff_profiles sp', 'sp.user_id = u.id', 'left')
            ->join('zones z', 'z.id = sp.zone_id', 'left')
            ->join('locations l', 'l.id = sp.location_id', 'left')
            ->whereIn('r.slug', ['staff', 'telecaller', 'operations'])
            ->where('u.deleted_at', null)
            ->orderBy('u.id', 'ASC')->get()->getResultArray();

        foreach ($staffRows as &$sr) {
            $uid = (int) $sr['id'];
            $sr['tasks_total']     = $db->table('tasks')->where('assigned_to', $uid)->countAllResults();
            $sr['tasks_pending']   = $db->table('tasks')->where('assigned_to', $uid)->whereIn('status', ['Pending', 'In Progress'])->countAllResults();
            $sr['tasks_completed'] = $db->table('tasks')->where(['assigned_to' => $uid, 'status' => 'Completed'])->countAllResults();
            $sr['tasks_overdue']   = $db->table('tasks')->where('assigned_to', $uid)->whereIn('status', ['Overdue', 'Escalated'])->countAllResults();
        }

        $tasks = $db->table('tasks t')
            ->select('t.*, u.full_name as assignee_name, p.property_code')
            ->join('users u', 'u.id = t.assigned_to')
            ->join('properties p', 'p.id = t.property_id', 'left')
            ->orderBy('t.id', 'DESC')->limit(30)->get()->getResultArray();

        $taskUpdates = $db->table('task_updates tu')
            ->select('tu.*, t.task_code, t.title as task_title, u.full_name as staff_name')
            ->join('tasks t', 't.id = tu.task_id')
            ->join('users u', 'u.id = tu.user_id')
            ->orderBy('tu.id', 'DESC')->limit(25)->get()->getResultArray();

        $announcements = $db->table('staff_announcements sa')
            ->select('sa.*, tu.full_name as target_name, cu.full_name as creator_name')
            ->join('users tu', 'tu.id = sa.target_user_id', 'left')
            ->join('users cu', 'cu.id = sa.created_by', 'left')
            ->orderBy('sa.id', 'DESC')->limit(15)->get()->getResultArray();

        return $this->renderView('admin/staff', [
            'pageTitle'     => 'Staff Management & Monitoring',
            'pageSubtitle'  => 'Add staff, assign departments/zones, assign tasks, inspect proof uploads & send instructions',
            'staffRows'     => $staffRows,
            'roles'         => $db->table('roles')->whereIn('slug', ['staff', 'telecaller', 'operations'])->where('is_active', 1)->get()->getResultArray(),
            'departments'   => $db->table('departments')->where('is_active', 1)->get()->getResultArray(),
            'zones'         => $db->table('zones')->where('is_active', 1)->get()->getResultArray(),
            'locations'     => $db->table('locations')->where('is_active', 1)->get()->getResultArray(),
            'properties'    => $db->table('properties')->select('id, property_code, title')->where('deleted_at', null)->get()->getResultArray(),
            'tasks'         => $tasks,
            'taskUpdates'   => $taskUpdates,
            'announcements' => $announcements,
        ]);
    }

    public function saveAnnouncementAjax()
    {
        $title = trim((string) $this->request->getPost('title'));
        $msg   = trim((string) $this->request->getPost('message'));
        $target = (int) $this->request->getPost('target_user_id') ?: null;
        $priority = (string) ($this->request->getPost('priority') ?: 'Normal');
        if ($title === '' || $msg === '') {
            return $this->jsonError('Announcement title and instructions are required.', 422);
        }
        $now = date('Y-m-d H:i:s');
        $this->db->table('staff_announcements')->insert([
            'title'          => $title,
            'message'        => $msg,
            'target_user_id' => $target,
            'priority'       => in_array($priority, ['Normal', 'High', 'Urgent'], true) ? $priority : 'Normal',
            'created_by'     => $this->currentUserId(),
            'created_at'     => $now,
            'updated_at'     => $now,
        ]);
        $annId = (int) $this->db->insertID();
        if ($target) {
            push_notification($target, "Instruction: {$title}", $msg, 'Alert', 'announcement', $annId, '/staff/dashboard');
        } else {
            $staffIds = array_column($this->db->table('users u')->select('u.id')->join('roles r', 'r.id = u.role_id')->whereIn('r.slug', ['staff', 'telecaller', 'operations'])->where('u.is_active', 1)->get()->getResultArray(), 'id');
            foreach ($staffIds as $sid) {
                push_notification((int) $sid, "Announcement: {$title}", $msg, 'Info', 'announcement', $annId, '/staff/dashboard');
            }
        }
        log_audit('ANNOUNCEMENT', 'staff', 'staff_announcement', $annId, "Sent staff instruction '{$title}'");
        return $this->jsonSuccess([], 'Instruction / announcement sent to staff.', 201);
    }

    public function staffHistoryAjax(int $userId)
    {
        $user = $this->db->table('users u')
            ->select('u.id, u.user_code, u.full_name, u.email, u.mobile, u.last_login_at, r.name as role_name, sp.staff_code, sp.department, sp.designation')
            ->join('roles r', 'r.id = u.role_id')
            ->join('staff_profiles sp', 'sp.user_id = u.id', 'left')
            ->where('u.id', $userId)->get()->getRowArray();
        if (! $user) {
            return $this->jsonError('Staff member not found.', 404);
        }
        $updates = $this->db->table('task_updates tu')
            ->select('tu.*, t.task_code, t.title as task_title')
            ->join('tasks t', 't.id = tu.task_id')
            ->where('tu.user_id', $userId)->orderBy('tu.id', 'DESC')->limit(20)->get()->getResultArray();
        $audits = $this->db->table('audit_logs')->where('user_id', $userId)->orderBy('id', 'DESC')->limit(20)->get()->getResultArray();
        return $this->jsonSuccess(['user' => $user, 'task_updates' => $updates, 'audits' => $audits]);
    }

    public function users()
    {
        $db = $this->db;
        $users = $db->table('users u')
            ->select('u.*, r.name as role_name, r.slug as role_slug, sp.staff_code, sp.department, sp.designation, sp.zone_id, sp.location_id, z.name as zone_name, l.name as location_name')
            ->join('roles r', 'r.id = u.role_id')
            ->join('staff_profiles sp', 'sp.user_id = u.id', 'left')
            ->join('zones z', 'z.id = sp.zone_id', 'left')
            ->join('locations l', 'l.id = sp.location_id', 'left')
            ->where('u.deleted_at', null)
            ->orderBy('u.id', 'ASC')->get()->getResultArray();

        $roles = $db->table('roles')->where('is_active', 1)->get()->getResultArray();
        $perms = $db->table('permissions')->orderBy('module, action')->get()->getResultArray();
        $rolePermsRaw = $db->table('role_permissions')->get()->getResultArray();
        $rolePermMap = [];
        foreach ($rolePermsRaw as $rp) {
            $rolePermMap[$rp['role_id']][] = (int) $rp['permission_id'];
        }
        $loginHistories = $db->table('login_histories')->orderBy('id', 'DESC')->limit(20)->get()->getResultArray();
        $recentTaskUpdates = $db->table('task_updates tu')
            ->select('tu.*, t.task_code, t.title as task_title, u.full_name as user_name')
            ->join('tasks t', 't.id = tu.task_id')
            ->join('users u', 'u.id = tu.user_id')
            ->orderBy('tu.id', 'DESC')->limit(15)->get()->getResultArray();

        return $this->renderView('admin/users', [
            'pageTitle'         => 'Staff, Roles & Access Monitoring',
            'pageSubtitle'      => 'Manage staff accounts, zones/departments, role permissions & real-time activity',
            'users'             => $users,
            'roles'             => $roles,
            'perms'             => $perms,
            'rolePermMap'       => $rolePermMap,
            'zones'             => $db->table('zones')->where('is_active', 1)->get()->getResultArray(),
            'locations'         => $db->table('locations')->where('is_active', 1)->get()->getResultArray(),
            'loginHistories'    => $loginHistories,
            'recentTaskUpdates' => $recentTaskUpdates,
        ]);
    }

    public function saveUserAjax()
    {
        $id     = (int) $this->request->getPost('id');
        $name   = trim((string) $this->request->getPost('full_name'));
        $email  = strtolower(trim((string) $this->request->getPost('email')));
        $mobile = trim((string) $this->request->getPost('mobile'));
        $roleId = (int) $this->request->getPost('role_id');
        $pwd    = (string) $this->request->getPost('password');

        if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || ! $roleId) {
            return $this->jsonError('Valid name, email and role are required.', 422);
        }

        $now = date('Y-m-d H:i:s');
        $data = [
            'role_id'    => $roleId,
            'full_name'  => $name,
            'email'      => $email,
            'mobile'     => $mobile ?: null,
            'updated_at' => $now,
        ];
        if ($pwd !== '') {
            $minLen = (int) get_setting('password_min_length', 8);
            if (strlen($pwd) < $minLen) {
                return $this->jsonError("Password must be at least {$minLen} characters.", 422);
            }
            $data['password_hash'] = password_hash($pwd, PASSWORD_BCRYPT);
        }

        if ($id > 0) {
            $this->db->table('users')->where('id', $id)->update($data);
            $userId = $id;
            log_audit('UPDATE', 'users', 'user', $id, "Updated user {$email}");
            $msg = 'User updated successfully.';
        } else {
            if ($pwd === '') {
                return $this->jsonError('Password is required for new users.', 422);
            }
            $data['user_code']  = generate_code('USR', 'users', 'user_code', 3);
            $data['is_active']  = 1;
            $data['created_at'] = $now;
            $this->db->table('users')->insert($data);
            $userId = (int) $this->db->insertID();
            log_audit('CREATE', 'users', 'user', $userId, "Created user {$email}");
            $msg = 'User created successfully.';
        }

        // Sync staff_profiles if department/zone/location provided or staff role
        $roleRow = $this->db->table('roles')->where('id', $roleId)->get()->getRowArray();
        if ($roleRow && in_array($roleRow['slug'], ['staff', 'telecaller', 'operations'], true)) {
            $spData = [
                'zone_id'     => (int) $this->request->getPost('zone_id') ?: null,
                'location_id' => (int) $this->request->getPost('location_id') ?: null,
                'department'  => trim((string) $this->request->getPost('department')) ?: 'Sales & Leasing',
                'designation' => trim((string) $this->request->getPost('designation')) ?: $roleRow['name'],
                'updated_at'  => $now,
            ];
            $existingSp = $this->db->table('staff_profiles')->where('user_id', $userId)->get()->getRowArray();
            if ($existingSp) {
                $this->db->table('staff_profiles')->where('user_id', $userId)->update($spData);
            } else {
                $spData['user_id']    = $userId;
                $spData['staff_code'] = generate_code('EMP', 'staff_profiles', 'staff_code', 3);
                $spData['is_active']  = 1;
                $spData['created_at'] = $now;
                $this->db->table('staff_profiles')->insert($spData);
            }
        }

        return $this->jsonSuccess(['id' => $userId], $msg, $id > 0 ? 200 : 201);
    }

    public function toggleUserAjax(int $id)
    {
        if ($id === $this->currentUserId()) {
            return $this->jsonError('You cannot deactivate your own Super Admin session.', 422);
        }
        $u = $this->db->table('users')->where('id', $id)->get()->getRowArray();
        if (! $u) {
            return $this->jsonError('User not found.', 404);
        }
        $newState = $u['is_active'] ? 0 : 1;
        $this->db->table('users')->where('id', $id)->update(['is_active' => $newState, 'updated_at' => date('Y-m-d H:i:s')]);
        log_audit($newState ? 'ACTIVATE' : 'DEACTIVATE', 'users', 'user', $id, "User {$u['email']} status set to {$newState}");
        return $this->jsonSuccess([], $newState ? 'User activated.' : 'User deactivated.');
    }

    public function saveRolePermissionsAjax()
    {
        $roleId = (int) $this->request->getPost('role_id');
        if ($roleId === 1) {
            return $this->jsonError('Super Admin always retains unrestricted permissions.', 422);
        }
        $permIds = $this->request->getPost('permission_ids') ?? [];
        $this->db->table('role_permissions')->where('role_id', $roleId)->delete();
        $now = date('Y-m-d H:i:s');
        foreach ($permIds as $pid) {
            $this->db->table('role_permissions')->insert([
                'role_id'       => $roleId,
                'permission_id' => (int) $pid,
                'created_at'    => $now,
            ]);
        }
        log_audit('RBAC_UPDATE', 'users', 'role', $roleId, "Updated permissions for role #{$roleId}");
        return $this->jsonSuccess([], 'Role permissions updated.');
    }

    public function settings()
    {
        $db = $this->db;
        $rows = $db->table('system_settings')->orderBy('setting_group, id')->get()->getResultArray();
        $grouped = [];
        foreach ($rows as $r) {
            $grouped[$r['setting_group']][] = $r;
        }
        $templates = $db->table('notification_templates')->get()->getResultArray();
        $modules   = $db->table('modules')->orderBy('sort_order')->get()->getResultArray();
        $users     = $db->table('users u')->select('u.id, u.full_name, u.email, u.role_id, r.name as role_name, r.slug as role_slug')->join('roles r', 'r.id = u.role_id')->where('r.slug !=', 'super_admin')->where('u.deleted_at', null)->orderBy('u.id')->get()->getResultArray();
        $perms     = $db->table('permissions')->orderBy('module, action')->get()->getResultArray();
        $rules     = $db->table('commission_rules')->orderBy('id', 'DESC')->get()->getResultArray();
        $stages    = $db->table('inquiry_stages')->orderBy('sort_order')->get()->getResultArray();
        $depts     = $db->table('departments')->orderBy('id', 'ASC')->get()->getResultArray();
        $roles     = $db->table('roles')->where('is_active', 1)->get()->getResultArray();

        return $this->renderView('admin/settings', [
            'pageTitle'    => 'Platform Settings & Control Centre',
            'pageSubtitle' => '12 governance modules: Roles, Permissions, Modules, Staff Access, Departments, Workflows, Reminders & Security',
            'grouped'      => $grouped,
            'templates'    => $templates,
            'modules'      => $modules,
            'staffUsers'   => $users,
            'permissions'  => $perms,
            'commRules'    => $rules,
            'stages'       => $stages,
            'departments'  => $depts,
            'roles'        => $roles,
        ]);
    }

    public function saveDepartmentAjax()
    {
        $id   = (int) $this->request->getPost('id');
        $name = trim((string) $this->request->getPost('name'));
        if ($name === '') {
            return $this->jsonError('Department name is required.', 422);
        }
        $now = date('Y-m-d H:i:s');
        $data = [
            'name'        => $name,
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'updated_at'  => $now,
        ];
        if ($id > 0) {
            $this->db->table('departments')->where('id', $id)->update($data);
            return $this->jsonSuccess([], 'Department updated.');
        }
        $data['code']       = trim((string) $this->request->getPost('code')) ?: generate_code('DEPT', 'departments', 'code', 3);
        $data['is_active']  = 1;
        $data['created_at'] = $now;
        $this->db->table('departments')->insert($data);
        return $this->jsonSuccess([], 'Department added.', 201);
    }

    public function toggleDepartmentAjax(int $id)
    {
        $row = $this->db->table('departments')->where('id', $id)->get()->getRowArray();
        if (! $row) {
            return $this->jsonError('Department not found.', 404);
        }
        $ns = $row['is_active'] ? 0 : 1;
        $this->db->table('departments')->where('id', $id)->update(['is_active' => $ns, 'updated_at' => date('Y-m-d H:i:s')]);
        return $this->jsonSuccess([], 'Department status updated.');
    }

    public function saveInquiryStageAjax()
    {
        $id   = (int) $this->request->getPost('id');
        $name = trim((string) $this->request->getPost('name'));
        if ($name === '') {
            return $this->jsonError('Stage name is required.', 422);
        }
        $now = date('Y-m-d H:i:s');
        $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', trim($name)));
        $data = [
            'name'             => $name,
            'slug'             => $slug,
            'color'            => (string) ($this->request->getPost('color') ?: 'primary'),
            'sort_order'       => (int) ($this->request->getPost('sort_order') ?: 10),
            'requires_consent' => (int) ($this->request->getPost('requires_consent') ? 1 : 0),
            'updated_at'       => $now,
        ];
        if ($id > 0) {
            $this->db->table('inquiry_stages')->where('id', $id)->update($data);
            return $this->jsonSuccess([], 'Inquiry stage updated.');
        }
        $data['is_active']  = 1;
        $data['created_at'] = $now;
        $this->db->table('inquiry_stages')->insert($data);
        return $this->jsonSuccess([], 'Inquiry stage added.', 201);
    }

    public function toggleInquiryStageAjax(int $id)
    {
        $row = $this->db->table('inquiry_stages')->where('id', $id)->get()->getRowArray();
        if (! $row) {
            return $this->jsonError('Stage not found.', 404);
        }
        $ns = $row['is_active'] ? 0 : 1;
        $this->db->table('inquiry_stages')->where('id', $id)->update(['is_active' => $ns, 'updated_at' => date('Y-m-d H:i:s')]);
        return $this->jsonSuccess([], 'Inquiry stage status updated.');
    }

    public function toggleModuleAjax(int $id)
    {
        $mod = $this->db->table('modules')->where('id', $id)->get()->getRowArray();
        if (! $mod) {
            return $this->jsonError('Module not found.', 404);
        }
        $newState = $mod['is_active'] ? 0 : 1;
        $this->db->table('modules')->where('id', $id)->update(['is_active' => $newState, 'updated_at' => date('Y-m-d H:i:s')]);
        log_audit('MODULE_TOGGLE', 'settings', 'module', $id, ($newState ? 'Activated' : 'Deactivated') . " module {$mod['name']}");
        return $this->jsonSuccess(['is_active' => $newState], "{$mod['name']} " . ($newState ? 'enabled' : 'disabled') . ' globally.');
    }

    public function getUserPermissionsAjax(int $userId)
    {
        $user = $this->db->table('users')->where('id', $userId)->get()->getRowArray();
        if (! $user) {
            return $this->jsonError('User not found.', 404);
        }
        $rolePerms = array_map('intval', array_column($this->db->table('role_permissions')->where('role_id', $user['role_id'])->get()->getResultArray(), 'permission_id'));
        $overrides = $this->db->table('user_permissions')->where('user_id', $userId)->get()->getResultArray();
        $effective = $rolePerms;
        foreach ($overrides as $ov) {
            $pid = (int) $ov['permission_id'];
            if ((int) $ov['allowed'] === 1 && ! in_array($pid, $effective, true)) {
                $effective[] = $pid;
            } elseif ((int) $ov['allowed'] === 0) {
                $effective = array_values(array_diff($effective, [$pid]));
            }
        }
        return $this->jsonSuccess(['role_perms' => $rolePerms, 'effective_perms' => $effective]);
    }

    public function saveUserPermissionsAjax()
    {
        $userId = (int) $this->request->getPost('user_id');
        $user   = $this->db->table('users')->where('id', $userId)->get()->getRowArray();
        if (! $user) {
            return $this->jsonError('User not found.', 404);
        }
        $selectedIds = array_map('intval', $this->request->getPost('permission_ids') ?? []);
        $rolePerms   = array_map('intval', array_column($this->db->table('role_permissions')->where('role_id', $user['role_id'])->get()->getResultArray(), 'permission_id'));
        $allPerms    = array_map('intval', array_column($this->db->table('permissions')->select('id')->get()->getResultArray(), 'id'));

        $this->db->table('user_permissions')->where('user_id', $userId)->delete();
        $now = date('Y-m-d H:i:s');
        foreach ($allPerms as $pid) {
            $inRole = in_array($pid, $rolePerms, true);
            $inSel  = in_array($pid, $selectedIds, true);
            if ($inSel && ! $inRole) {
                $this->db->table('user_permissions')->insert(['user_id' => $userId, 'permission_id' => $pid, 'allowed' => 1, 'created_at' => $now]);
            } elseif (! $inSel && $inRole) {
                $this->db->table('user_permissions')->insert(['user_id' => $userId, 'permission_id' => $pid, 'allowed' => 0, 'created_at' => $now]);
            }
        }
        log_audit('USER_PERMS_UPDATE', 'settings', 'user', $userId, "Updated user-specific feature permissions for {$user['full_name']}");
        return $this->jsonSuccess([], "Dynamic permissions saved for {$user['full_name']}. Takes effect immediately.");
    }

    public function saveCommissionRuleAjax()
    {
        $id = (int) $this->request->getPost('id');
        $name = trim((string) $this->request->getPost('name'));
        if ($name === '') {
            return $this->jsonError('Rule name is required.', 422);
        }
        $now = date('Y-m-d H:i:s');
        $data = [
            'name'              => $name,
            'deal_type'         => (string) ($this->request->getPost('deal_type') ?: 'All'),
            'calc_type'         => (string) ($this->request->getPost('calc_type') ?: 'percentage'),
            'rate_or_amount'    => (float) $this->request->getPost('rate_or_amount'),
            'min_deal_amount'   => (float) $this->request->getPost('min_deal_amount'),
            'eligibility_stage' => (string) ($this->request->getPost('eligibility_stage') ?: 'Deal Successful'),
            'release_condition' => (string) ($this->request->getPost('release_condition') ?: 'On Deal Closure'),
            'is_active'         => (int) ($this->request->getPost('is_active') ?? 1),
            'updated_at'        => $now,
        ];
        if ($id > 0) {
            $existingRule = $this->db->table('commission_rules')->where('id', $id)->get()->getRowArray();
            if (! $existingRule) {
                return $this->jsonError('Commission rule not found.', 404);
            }
            $newVersion = ((int) ($existingRule['version'] ?? 1)) + 1;
            $data['version'] = $newVersion;
            $this->db->table('commission_rules')->where('id', $id)->update($data);
            log_audit('UPDATE_COMMISSION_RULE', 'settings', 'commission_rule', $id, "Updated commission rule '{$name}' to v{$newVersion}");
            return $this->jsonSuccess(['version' => $newVersion], "Commission rule updated (v{$newVersion}).");
        }
        $data['version']    = 1;
        $data['created_at'] = $now;
        $this->db->table('commission_rules')->insert($data);
        $ruleId = (int) $this->db->insertID();
        log_audit('CREATE_COMMISSION_RULE', 'settings', 'commission_rule', $ruleId, "Created commission rule '{$name}' v1");
        return $this->jsonSuccess(['id' => $ruleId, 'version' => 1], 'Commission rule added (v1).', 201);
    }

    public function saveSettingsAjax()
    {
        $settings = $this->request->getPost('settings');
        if (! is_array($settings)) {
            return $this->jsonError('No settings payload received.', 422);
        }
        $now = date('Y-m-d H:i:s');
        foreach ($settings as $key => $val) {
            $this->db->table('system_settings')->where('setting_key', $key)->update([
                'setting_value' => is_array($val) ? json_encode($val) : (string) $val,
                'updated_by'    => $this->currentUserId(),
                'updated_at'    => $now,
            ]);
        }
        log_audit('UPDATE_SETTINGS', 'settings', 'system_settings', null, 'Updated platform configuration settings');
        return $this->jsonSuccess([], 'Platform settings saved.');
    }

    public function saveTemplateAjax()
    {
        $id = (int) $this->request->getPost('id');
        $this->db->table('notification_templates')->where('id', $id)->update([
            'subject'       => trim((string) $this->request->getPost('subject')),
            'body_template' => trim((string) $this->request->getPost('body_template')),
            'channel'       => (string) $this->request->getPost('channel'),
            'is_active'     => (int) $this->request->getPost('is_active') ? 1 : 0,
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);
        log_audit('UPDATE', 'settings', 'notification_template', $id, "Updated notification template #{$id}");
        return $this->jsonSuccess([], 'Notification template saved.');
    }

    public function backupDatabase()
    {
        $tables = $this->db->listTables();
        $export = ['exported_at' => date('Y-m-d H:i:s'), 'database' => 'balaji_realty_db', 'tables' => []];
        foreach ($tables as $t) {
            $export['tables'][$t] = $this->db->table($t)->get()->getResultArray();
        }
        log_audit('BACKUP', 'settings', 'database', null, 'Downloaded full JSON database backup');
        return $this->response
            ->setHeader('Content-Type', 'application/json')
            ->setHeader('Content-Disposition', 'attachment; filename="balaji_realty_backup_' . date('Ymd_His') . '.json"')
            ->setBody(json_encode($export, JSON_PRETTY_PRINT));
    }

    public function audit()
    {
        $logs = $this->db->table('audit_logs')->orderBy('id', 'DESC')->limit(150)->get()->getResultArray();
        return $this->renderView('admin/audit', [
            'pageTitle'    => 'Audit Trail',
            'pageSubtitle' => 'Immutable history of create, update, approval, login & financial actions',
            'logs'         => $logs,
        ]);
    }
}
