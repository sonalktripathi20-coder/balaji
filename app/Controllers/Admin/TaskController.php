<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class TaskController extends BaseController
{
    public function index()
    {
        $db = $this->db;
        return $this->renderView('tasks/index', [
            'pageTitle'    => 'Tasks & Escalations',
            'pageSubtitle' => 'Staff task assignment, progress proof, comments & automated overdue escalation',
            'staffUsers'   => $db->table('users u')->select('u.id, u.full_name, r.name as role_name')->join('roles r', 'r.id = u.role_id')->whereIn('r.slug', ['staff', 'telecaller', 'operations', 'super_admin'])->where('u.is_active', 1)->get()->getResultArray(),
            'properties'   => $db->table('properties')->select('id, property_code, title')->where('deleted_at', null)->get()->getResultArray(),
        ]);
    }

    public function listAjax()
    {
        $builder = $this->db->table('tasks t')
            ->select('t.*, au.full_name as assignee_name, cu.full_name as creator_name, p.property_code')
            ->join('users au', 'au.id = t.assigned_to')
            ->join('users cu', 'cu.id = t.assigned_by')
            ->join('properties p', 'p.id = t.property_id', 'left');

        if (in_array($this->currentRole(), ['staff', 'telecaller'], true)) {
            $builder->where('t.assigned_to', $this->currentUserId());
        }
        if ($status = trim((string) $this->request->getGet('status'))) {
            $builder->where('t.status', $status);
        }
        $rows = $builder->orderBy('t.deadline', 'ASC')->get()->getResultArray();
        return $this->jsonSuccess($rows);
    }

    public function detailsAjax(int $id)
    {
        $task = $this->db->table('tasks t')
            ->select('t.*, au.full_name as assignee_name, cu.full_name as creator_name, p.property_code, p.title as property_title')
            ->join('users au', 'au.id = t.assigned_to')
            ->join('users cu', 'cu.id = t.assigned_by')
            ->join('properties p', 'p.id = t.property_id', 'left')
            ->where('t.id', $id)->get()->getRowArray();
        if (! $task) {
            return $this->jsonError('Task not found.', 404);
        }
        if (in_array($this->currentRole(), ['staff', 'telecaller'], true) && (int) $task['assigned_to'] !== $this->currentUserId()) {
            return $this->jsonError('Access Denied to unassigned task.', 403);
        }
        $updates = $this->db->table('task_updates tu')
            ->select('tu.*, u.full_name as actor_name')
            ->join('users u', 'u.id = tu.user_id')
            ->where('tu.task_id', $id)
            ->orderBy('tu.id', 'DESC')->get()->getResultArray();
        return $this->jsonSuccess(['task' => $task, 'updates' => $updates]);
    }

    public function reviewTaskAjax(int $id)
    {
        $task = $this->db->table('tasks')->where('id', $id)->get()->getRowArray();
        if (! $task) {
            return $this->jsonError('Task not found.', 404);
        }
        $decision = $this->request->getPost('review_status') === 'Approved' ? 'Approved' : 'Revision Requested';
        $feedback = trim((string) $this->request->getPost('admin_feedback'));
        $now      = date('Y-m-d H:i:s');
        $newStatus = $decision === 'Approved' ? 'Completed' : 'In Progress';

        $this->db->table('tasks')->where('id', $id)->update([
            'review_status'  => $decision,
            'admin_feedback' => $feedback ?: null,
            'status'         => $newStatus,
            'completed_at'   => $decision === 'Approved' ? ($task['completed_at'] ?: $now) : null,
            'updated_at'     => $now,
        ]);
        $this->db->table('task_updates')->insert([
            'task_id'     => $id,
            'user_id'     => $this->currentUserId(),
            'update_type' => 'Supervisor Review',
            'comment'     => "[{$decision}] " . ($feedback ?: 'Reviewed by supervisor.'),
            'old_status'  => $task['status'],
            'new_status'  => $newStatus,
            'created_at'  => $now,
        ]);
        push_notification((int) $task['assigned_to'], "Task {$decision}: {$task['task_code']}", $feedback ?: "Supervisor marked task {$decision}.", 'Task', 'task', $id, '/tasks');
        log_audit('TASK_REVIEW', 'tasks', 'task', $id, "Marked task {$task['task_code']} review as {$decision}");
        return $this->jsonSuccess([], "Task marked {$decision}.");
    }

    public function saveAjax()
    {
        $title = trim((string) $this->request->getPost('title'));
        $assignedTo = in_array($this->currentRole(), ['super_admin', 'operations'], true)
            ? (int) $this->request->getPost('assigned_to')
            : $this->currentUserId();
        $deadline = $this->request->getPost('deadline');
        if ($title === '' || ! $assignedTo || ! $deadline) {
            return $this->jsonError('Title, assignee and deadline are required.', 422);
        }
        $now = date('Y-m-d H:i:s');
        $code = generate_code('TSK-' . date('Y'), 'tasks', 'task_code', 3);
        $this->db->table('tasks')->insert([
            'task_code'   => $code,
            'title'       => $title,
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'assigned_to' => $assignedTo,
            'assigned_by' => $this->currentUserId(),
            'property_id' => (int) $this->request->getPost('property_id') ?: null,
            'priority'    => (string) ($this->request->getPost('priority') ?: 'Medium'),
            'start_date'  => $this->request->getPost('start_date') ?: date('Y-m-d'),
            'deadline'    => str_replace('T', ' ', $deadline),
            'status'      => 'Pending',
            'created_at'  => $now,
            'updated_at'  => $now,
        ]);
        $id = (int) $this->db->insertID();
        push_notification($assignedTo, "New Task: {$code}", $title, 'Task', 'task', $id, '/tasks');
        log_audit('CREATE', 'tasks', 'task', $id, "Assigned task {$code} to user #{$assignedTo}");
        return $this->jsonSuccess(['id' => $id], "Task {$code} assigned.");
    }

    public function updateStatusAjax(int $id)
    {
        $task = $this->db->table('tasks')->where('id', $id)->get()->getRowArray();
        if (! $task) {
            return $this->jsonError('Task not found.', 404);
        }
        if (in_array($this->currentRole(), ['staff', 'telecaller'], true) && (int) $task['assigned_to'] !== $this->currentUserId()) {
            return $this->jsonError('Access Denied: You can only update tasks assigned to you.', 403);
        }
        $newStatus = (string) $this->request->getPost('status');
        if (! in_array($newStatus, ['Pending', 'In Progress', 'Completed', 'Overdue', 'Escalated'], true)) {
            return $this->jsonError('Invalid task status.', 422);
        }
        $comment   = trim((string) $this->request->getPost('comment'));
        $now       = date('Y-m-d H:i:s');

        $proofPath = $task['completion_proof_path'];
        try {
            $file = $this->request->getFile('proof_file');
            if ($file && $file->isValid()) {
                $saved = safe_upload($file, 'tasks', ['pdf', 'jpg', 'jpeg', 'png']);
                $proofPath = $saved['file_path'] ?? $proofPath;
            }
        } catch (\Throwable $e) {
            return $this->jsonError($e->getMessage(), 422);
        }

        $submitReview = (bool) $this->request->getPost('submit_for_review') || $newStatus === 'Completed';
        $upd = [
            'status'                => $newStatus,
            'review_status'         => $submitReview ? 'Pending Review' : $task['review_status'],
            'completion_proof_path' => $proofPath,
            'updated_at'            => $now,
        ];
        if ($newStatus === 'Completed') {
            $upd['completed_at']     = $now;
            $upd['completion_notes'] = $comment;
        }
        $this->db->table('tasks')->where('id', $id)->update($upd);
        $this->db->table('task_updates')->insert([
            'task_id'         => $id,
            'user_id'         => $this->currentUserId(),
            'update_type'     => $submitReview ? 'Submitted for Review' : 'Status Change',
            'comment'         => $comment ?: "Status changed to {$newStatus}",
            'attachment_path' => $proofPath,
            'old_status'      => $task['status'],
            'new_status'      => $newStatus,
            'created_at'      => $now,
        ]);
        if ((int) $task['assigned_by'] > 0 && (int) $task['assigned_by'] !== $this->currentUserId()) {
            push_notification((int) $task['assigned_by'], "Task Update: {$task['task_code']}", "Staff updated '{$task['title']}' to {$newStatus}.", 'Task', 'task', $id, '/admin/staff');
        }
        log_audit('UPDATE', 'tasks', 'task', $id, "Task {$task['task_code']} marked {$newStatus}");
        return $this->jsonSuccess([], "Task updated to {$newStatus}.");
    }

    public function requestReassignmentAjax(int $id)
    {
        $task = $this->db->table('tasks')->where('id', $id)->get()->getRowArray();
        if (! $task) {
            return $this->jsonError('Task not found.', 404);
        }
        if (in_array($this->currentRole(), ['staff', 'telecaller'], true) && (int) $task['assigned_to'] !== $this->currentUserId()) {
            return $this->jsonError('Access Denied: You can only request reassignment for your own tasks.', 403);
        }
        $reason = trim((string) $this->request->getPost('reason'));
        if ($reason === '') {
            return $this->jsonError('Please enter a reason for requesting task reassignment.', 422);
        }
        $preferredId = (int) $this->request->getPost('preferred_staff_id') ?: null;
        $prefName    = '';
        if ($preferredId) {
            $prefRow = $this->db->table('users')->select('full_name')->where('id', $preferredId)->get()->getRowArray();
            $prefName = $prefRow ? " (Suggested: {$prefRow['full_name']})" : '';
        }
        $now  = date('Y-m-d H:i:s');
        $note = "Reassignment Requested: {$reason}{$prefName}";

        $this->db->table('task_updates')->insert([
            'task_id'     => $id,
            'user_id'     => $this->currentUserId(),
            'update_type' => 'Reassignment',
            'comment'     => $note,
            'old_status'  => $task['status'],
            'new_status'  => $task['status'],
            'created_at'  => $now,
        ]);

        $actor = current_user()['full_name'] ?? 'Staff';
        push_notification(1, "Reassignment Request: {$task['task_code']}", "{$actor} requested reassignment of '{$task['title']}'. Reason: {$reason}{$prefName}", 'Alert', 'task', $id, '/admin/staff');
        if ((int) $task['assigned_by'] > 1) {
            push_notification((int) $task['assigned_by'], "Reassignment Request: {$task['task_code']}", "{$actor} requested reassignment: {$reason}", 'Alert', 'task', $id, '/tasks');
        }
        log_audit('REASSIGN_REQUEST', 'tasks', 'task', $id, "Requested reassignment for {$task['task_code']}: {$reason}");
        return $this->jsonSuccess([], "Reassignment request sent to Super Admin for {$task['task_code']}.");
    }

    public function runEscalationAjax()
    {
        $now = date('Y-m-d H:i:s');
        $overdueTasks = $this->db->table('tasks')
            ->whereIn('status', ['Pending', 'In Progress', 'Overdue'])
            ->where('deadline <', $now)
            ->get()->getResultArray();

        $count = 0;
        foreach ($overdueTasks as $t) {
            if ($t['status'] !== 'Escalated') {
                $this->db->table('tasks')->where('id', $t['id'])->update([
                    'status'       => 'Escalated',
                    'escalated_to' => 1,
                    'escalated_at' => $now,
                    'updated_at'   => $now,
                ]);
                $this->db->table('task_updates')->insert([
                    'task_id'     => $t['id'],
                    'user_id'     => $this->currentUserId(),
                    'update_type' => 'Escalation',
                    'comment'     => 'Automatically escalated due to missed deadline.',
                    'old_status'  => $t['status'],
                    'new_status'  => 'Escalated',
                    'created_at'  => $now,
                ]);
                push_notification((int) $t['assigned_to'], "Task Escalated: {$t['task_code']}", "Task '{$t['title']}' missed its deadline and was escalated.", 'Alert', 'task', (int) $t['id'], '/tasks');
                push_notification(1, "Manager Escalation: {$t['task_code']}", "Overdue task '{$t['title']}' escalated to Super Admin.", 'Alert', 'task', (int) $t['id'], '/tasks');
                $count++;
            }
        }
        return $this->jsonSuccess(['escalated' => $count], "Smart Escalation completed: {$count} overdue task(s) escalated.");
    }

    // MAINTENANCE REQUESTS / COMPLAINTS
    public function maintenance()
    {
        $db = $this->db;
        $propBuilder = $db->table('properties')->select('id, property_code, title')->where('deleted_at', null);
        if ($this->currentRole() === 'owner') {
            $propBuilder->where('owner_id', $this->getLinkedOwnerId() ?? 0);
        } elseif ($this->currentRole() === 'tenant') {
            $tid = $this->getLinkedTenantId() ?? 0;
            $agPropIds = array_column($db->table('agreements')->select('property_id')->where('tenant_id', $tid)->get()->getResultArray(), 'property_id');
            $propBuilder->whereIn('id', $agPropIds ?: [-1]);
        }
        return $this->renderView('maintenance/index', [
            'pageTitle'    => 'Maintenance & Complaints',
            'pageSubtitle' => 'Property maintenance tickets & tenant/owner complaint tracking',
            'properties'   => $propBuilder->get()->getResultArray(),
            'staffUsers'   => $db->table('users u')->select('u.id, u.full_name')->join('roles r', 'r.id = u.role_id')->whereIn('r.slug', ['operations', 'staff'])->get()->getResultArray(),
        ]);
    }

    public function listMaintenanceAjax()
    {
        $builder = $this->db->table('maintenance_requests mr')
            ->select('mr.*, p.property_code, p.title as property_title, u.full_name as requester_name, au.full_name as assigned_name')
            ->join('properties p', 'p.id = mr.property_id')
            ->join('users u', 'u.id = mr.requested_by_user_id')
            ->join('users au', 'au.id = mr.assigned_to', 'left');

        if ($this->currentRole() === 'owner') {
            $builder->where('mr.owner_id', $this->getLinkedOwnerId() ?? 0);
        } elseif ($this->currentRole() === 'tenant') {
            $builder->where('mr.tenant_id', $this->getLinkedTenantId() ?? 0);
        }
        $rows = $builder->orderBy('mr.id', 'DESC')->get()->getResultArray();
        return $this->jsonSuccess($rows);
    }

    public function saveMaintenanceAjax()
    {
        $propId = (int) $this->request->getPost('property_id');
        $title  = trim((string) $this->request->getPost('title'));
        if (! $propId || $title === '') {
            return $this->jsonError('Property and issue title are required.', 422);
        }
        $prop       = $this->db->table('properties')->where('id', $propId)->get()->getRowArray();
        $now        = date('Y-m-d H:i:s');
        $code       = generate_code('MNT-' . date('Y'), 'maintenance_requests', 'ticket_number', 3);
        $assignedTo = (int) $this->request->getPost('assigned_to') ?: null;

        $this->db->table('maintenance_requests')->insert([
            'ticket_number'        => $code,
            'property_id'          => $propId,
            'requested_by_user_id' => $this->currentUserId(),
            'owner_id'             => $prop['owner_id'] ?? null,
            'tenant_id'            => $this->getLinkedTenantId(),
            'assigned_to'          => $assignedTo,
            'vendor_name'          => trim((string) $this->request->getPost('vendor_name')) ?: null,
            'vendor_mobile'        => trim((string) $this->request->getPost('vendor_mobile')) ?: null,
            'category'             => (string) ($this->request->getPost('category') ?: 'General'),
            'title'                => $title,
            'description'          => trim((string) $this->request->getPost('description')),
            'priority'             => (string) ($this->request->getPost('priority') ?: 'Medium'),
            'status'               => $assignedTo ? 'Assigned' : 'Open',
            'deadline'             => $this->request->getPost('deadline') ?: date('Y-m-d', strtotime('+5 days')),
            'estimated_cost'       => (float) $this->request->getPost('estimated_cost'),
            'created_at'           => $now,
            'updated_at'           => $now,
        ]);
        $id = (int) $this->db->insertID();
        push_notification(4, "New Maintenance Ticket {$code}", "{$title} ({$prop['property_code']})", 'Warning', 'maintenance', $id, '/maintenance');
        if ($assignedTo && $assignedTo !== 4) {
            push_notification($assignedTo, "Assigned Maintenance Ticket {$code}", "{$title} ({$prop['property_code']})", 'Task', 'maintenance', $id, '/maintenance');
        }
        log_audit('CREATE', 'maintenance', 'maintenance_request', $id, "Created maintenance ticket {$code}");
        return $this->jsonSuccess(['id' => $id], "Ticket {$code} submitted.", 201);
    }

    public function updateMaintenanceAjax(int $id)
    {
        if (! in_array($this->currentRole(), ['super_admin', 'operations', 'staff'], true)) {
            return $this->jsonError('Forbidden.', 403);
        }
        $ticket = $this->db->table('maintenance_requests')->where('id', $id)->get()->getRowArray();
        if (! $ticket) {
            return $this->jsonError('Maintenance ticket not found.', 404);
        }
        $status     = (string) ($this->request->getPost('status') ?: 'In Progress');
        $assignedTo = (int) $this->request->getPost('assigned_to') ?: null;
        $actualCost = (float) $this->request->getPost('actual_cost');
        $vendorName = trim((string) $this->request->getPost('vendor_name'));
        $vendorMob  = trim((string) $this->request->getPost('vendor_mobile'));
        $deadline   = trim((string) $this->request->getPost('deadline'));
        $now        = date('Y-m-d H:i:s');

        $upd = [
            'status'           => $status,
            'actual_cost'      => $actualCost,
            'resolution_notes' => trim((string) $this->request->getPost('resolution_notes')) ?: null,
            'updated_at'       => $now,
        ];
        if ($vendorName !== '') {
            $upd['vendor_name'] = $vendorName;
        }
        if ($vendorMob !== '') {
            $upd['vendor_mobile'] = $vendorMob;
        }
        if ($deadline !== '') {
            $upd['deadline'] = $deadline;
        }
        if ($assignedTo) {
            $upd['assigned_to'] = $assignedTo;
            push_notification($assignedTo, "Maintenance Assigned #{$id}", "Maintenance ticket {$ticket['ticket_number']} assigned to you ({$status}).", 'Task', 'maintenance', $id, '/maintenance');
        }
        if ($evFile = $this->request->getFile('evidence_file')) {
            if ($evFile->isValid() && ! $evFile->hasMoved()) {
                try {
                    $saved = safe_upload($evFile, 'maintenance', ['jpg', 'jpeg', 'png', 'pdf']);
                    if ($saved) {
                        $upd['completion_proof_path'] = $saved['file_path'];
                    }
                } catch (\Throwable $e) {
                    return $this->jsonError($e->getMessage(), 422);
                }
            }
        }
        if ($status === 'Resolved' || $status === 'Closed') {
            $upd['resolved_at'] = $now;
        }
        $this->db->table('maintenance_requests')->where('id', $id)->update($upd);

        // Optional automatic expense creation for maintenance expense tracking (subject to maker-checker approval)
        if ($actualCost > 0 && (int) $this->request->getPost('create_expense') === 1) {
            $expTitle = "Maintenance {$ticket['ticket_number']}: {$ticket['title']}";
            $already  = $this->db->table('expenses')->where(['property_id' => $ticket['property_id'], 'title' => $expTitle])->get()->getRowArray();
            if (! $already) {
                $cat = $this->db->table('expense_categories')->like('name', 'Maint')->get()->getRowArray()
                    ?: $this->db->table('expense_categories')->orderBy('id', 'ASC')->get()->getRowArray();
                $this->db->table('expenses')->insert([
                    'expense_code'        => generate_code('EXP-' . date('Y'), 'expenses', 'expense_code', 3),
                    'expense_category_id' => $cat ? (int) $cat['id'] : 1,
                    'property_id'         => (int) $ticket['property_id'],
                    'title'               => $expTitle,
                    'description'         => $upd['resolution_notes'] ?: "Maintenance resolution cost for {$ticket['ticket_number']}",
                    'amount'              => $actualCost,
                    'expense_date'        => date('Y-m-d'),
                    'vendor_name'         => $vendorName ?: ($ticket['vendor_name'] ?: 'Maintenance Vendor'),
                    'vendor_mobile'       => $vendorMob ?: ($ticket['vendor_mobile'] ?: null),
                    'payment_status'      => 'Pending',
                    'approval_status'     => 'Pending',
                    'created_by'          => $this->currentUserId(),
                    'created_at'          => $now,
                    'updated_at'          => $now,
                ]);
            }
        }

        log_audit('UPDATE', 'maintenance', 'maintenance_request', $id, "Updated maintenance ticket {$ticket['ticket_number']} to {$status}");
        return $this->jsonSuccess([], "Ticket {$ticket['ticket_number']} updated to {$status}.");
    }

    public function confirmMaintenanceAjax(int $id)
    {
        $ticket = $this->db->table('maintenance_requests')->where('id', $id)->get()->getRowArray();
        if (! $ticket) {
            return $this->jsonError('Maintenance ticket not found.', 404);
        }
        if (! in_array($ticket['status'], ['Resolved', 'Closed'], true)) {
            return $this->jsonError('Ticket must be marked Resolved before customer confirmation.', 422);
        }
        $role = $this->currentRole();
        if ($role === 'owner' && (int) ($ticket['owner_id'] ?? 0) !== (int) ($this->getLinkedOwnerId() ?? -1)) {
            return $this->jsonError('Access Denied: Not your property ticket.', 403);
        }
        if ($role === 'tenant' && (int) ($ticket['tenant_id'] ?? 0) !== (int) ($this->getLinkedTenantId() ?? -1)) {
            return $this->jsonError('Access Denied: Not your maintenance request.', 403);
        }
        $now   = date('Y-m-d H:i:s');
        $notes = trim((string) $this->request->getPost('customer_confirmation_notes')) ?: 'Confirmed satisfactory resolution';
        $this->db->table('maintenance_requests')->where('id', $id)->update([
            'customer_confirmed'          => 1,
            'customer_confirmation_notes' => $notes,
            'customer_confirmed_at'       => $now,
            'status'                      => 'Closed',
            'updated_at'                  => $now,
        ]);
        log_audit('CONFIRM_MAINTENANCE', 'maintenance', 'maintenance_request', $id, "Customer confirmed closure of {$ticket['ticket_number']}: {$notes}");
        return $this->jsonSuccess([], "Maintenance ticket {$ticket['ticket_number']} confirmed and closed.");
    }
}
