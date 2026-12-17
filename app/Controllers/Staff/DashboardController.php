<?php

namespace App\Controllers\Staff;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function index()
    {
        $uid = $this->currentUserId();
        $db  = $this->db;

        $myProperties = $db->table('properties')->where('deleted_at', null)
            ->groupStart()->where('assigned_staff_id', $uid)->orWhere('created_by', $uid)->groupEnd()
            ->countAllResults();
        $myCustomers  = $db->table('customers')->where(['assigned_staff_id' => $uid, 'deleted_at' => null])->countAllResults();
        $myLeads      = $db->table('leads')->where(['assigned_staff_id' => $uid, 'status' => 'Active'])->countAllResults();
        $myDeals      = $db->table('deals')->where('assigned_staff_id', $uid)->countAllResults();

        $totalTasks     = $db->table('tasks')->where('assigned_to', $uid)->countAllResults();
        $completedTasks = $db->table('tasks')->where(['assigned_to' => $uid, 'status' => 'Completed'])->countAllResults();
        $completionRate = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 100;

        $properties = $db->table('properties p')
            ->select('p.*, l.name as location_name, cu.full_name as created_by_name')
            ->join('locations l', 'l.id = p.location_id', 'left')
            ->join('users cu', 'cu.id = p.created_by', 'left')
            ->where('p.deleted_at', null)
            ->groupStart()->where('p.assigned_staff_id', $uid)->orWhere('p.created_by', $uid)->groupEnd()
            ->orderBy('p.id', 'DESC')->limit(8)->get()->getResultArray();

        $leads = $db->table('leads l')
            ->select('l.*, s.name as stage_name, s.color as stage_color, p.property_code')
            ->join('inquiry_stages s', 's.id = l.stage_id', 'left')
            ->join('properties p', 'p.id = l.preferred_property_id', 'left')
            ->groupStart()->where('l.assigned_staff_id', $uid)->orWhere('l.assigned_telecaller_id', $uid)->groupEnd()
            ->orderBy('l.id', 'DESC')->limit(8)->get()->getResultArray();

        $tasks = $db->table('tasks')
            ->where('assigned_to', $uid)
            ->whereIn('status', ['Pending', 'In Progress', 'Overdue', 'Escalated'])
            ->orderBy('deadline', 'ASC')->limit(8)->get()->getResultArray();

        $followups = $db->table('followups f')
            ->select('f.*, l.lead_code, l.customer_name, l.mobile')
            ->join('leads l', 'l.id = f.lead_id')
            ->where('f.user_id', $uid)
            ->where('f.status', 'Pending')
            ->orderBy('f.scheduled_at', 'ASC')->limit(6)->get()->getResultArray();

        $dealsList = $db->table('deals d')
            ->select('d.*, p.property_code, p.title as property_title, c.full_name as customer_name')
            ->join('properties p', 'p.id = d.property_id', 'left')
            ->join('customers c', 'c.id = d.customer_id', 'left')
            ->where('d.assigned_staff_id', $uid)
            ->orderBy('d.id', 'DESC')->limit(6)->get()->getResultArray();

        $notifications = $db->table('notifications')
            ->where('user_id', $uid)
            ->orderBy('id', 'DESC')->limit(8)->get()->getResultArray();

        $announcements = $db->table('staff_announcements sa')
            ->select('sa.*, u.full_name as sender_name')
            ->join('users u', 'u.id = sa.created_by', 'left')
            ->groupStart()->where('sa.target_user_id', $uid)->orWhere('sa.target_user_id', null)->groupEnd()
            ->orderBy('sa.id', 'DESC')->limit(5)->get()->getResultArray();

        $recentUpdates = $db->table('task_updates tu')
            ->select('tu.*, t.task_code, t.title as task_title')
            ->join('tasks t', 't.id = tu.task_id')
            ->where('tu.user_id', $uid)
            ->orderBy('tu.id', 'DESC')->limit(6)->get()->getResultArray();

        $myConversions = $db->table('leads')->where('status', 'Converted')
            ->groupStart()->where('assigned_staff_id', $uid)->orWhere('assigned_telecaller_id', $uid)->groupEnd()
            ->countAllResults();
        $myFollowupsDone = $db->table('followups')->where(['user_id' => $uid, 'status' => 'Completed'])->countAllResults();
        $overdueTasks    = $db->table('tasks')->where('assigned_to', $uid)->whereIn('status', ['Overdue', 'Escalated'])->countAllResults();

        // Dedicated Telecalling Summary inside Staff Dashboard (only when authorized)
        $telecallingStats = null;
        if (has_permission('telecalling.view')) {
            $today = date('Y-m-d');
            $now   = date('Y-m-d H:i:s');
            $telecallingStats = [
                'daily_calls'          => $db->table('call_logs')->where('telecaller_id', $uid)->like('called_at', $today, 'after')->countAllResults(),
                'total_calls'          => $db->table('call_logs')->where('telecaller_id', $uid)->countAllResults(),
                'pending_callbacks'    => $db->table('call_logs')->where(['telecaller_id' => $uid, 'outcome' => 'Call Back'])->countAllResults() + $db->table('call_logs')->where(['telecaller_id' => $uid, 'outcome' => 'Call Back Later'])->countAllResults(),
                'successful_connects'  => $db->table('call_logs')->where('telecaller_id', $uid)->whereIn('outcome', ['Interested', 'Site Visit Required', 'Converted'])->countAllResults(),
                'conversions'          => $db->table('call_logs')->where(['telecaller_id' => $uid, 'outcome' => 'Converted'])->countAllResults(),
                'overdue_followups'    => $db->table('leads')->where('assigned_telecaller_id', $uid)->where('next_followup_at <', $now)->where('status', 'Active')->countAllResults(),
            ];
        }

        // Dynamic feature shortcuts unlocked by Super Admin
        $extraShortcuts = [];
        if (has_permission('customers.view')) {
            $extraShortcuts[] = ['label' => 'Customers & KYC', 'url' => 'customers', 'icon' => 'bi-people', 'color' => 'primary'];
        }
        if (has_permission('invoices.view')) {
            $extraShortcuts[] = ['label' => 'Invoices & Billing', 'url' => 'invoices', 'icon' => 'bi-receipt', 'color' => 'success'];
        }
        if (has_permission('expenses.view')) {
            $extraShortcuts[] = ['label' => 'Expenses', 'url' => 'expenses', 'icon' => 'bi-cash-stack', 'color' => 'warning'];
        }
        if (has_permission('agreements.view')) {
            $extraShortcuts[] = ['label' => 'Agreements', 'url' => 'agreements', 'icon' => 'bi-file-earmark-text', 'color' => 'info'];
        }
        if (has_permission('reports.view')) {
            $extraShortcuts[] = ['label' => 'Reports & Exports', 'url' => 'reports', 'icon' => 'bi-bar-chart-line', 'color' => 'info'];
        }
        if (has_permission('inspections.view')) {
            $extraShortcuts[] = ['label' => 'Inspections Tracker', 'url' => 'inspections', 'icon' => 'bi-clipboard2-check', 'color' => 'primary'];
        }

        return $this->renderView('staff/dashboard', [
            'pageTitle'        => 'Staff Personal Workspace',
            'pageSubtitle'     => 'My assigned tasks, deadlines, leads, properties, deals & authorized telecalling',
            'counts'           => compact('myProperties', 'myCustomers', 'myLeads', 'myDeals', 'totalTasks', 'completedTasks', 'completionRate', 'myConversions', 'myFollowupsDone', 'overdueTasks'),
            'properties'       => $properties,
            'leads'            => $leads,
            'dealsList'        => $dealsList,
            'tasks'            => $tasks,
            'followups'        => $followups,
            'notifications'    => $notifications,
            'announcements'    => $announcements,
            'recentUpdates'    => $recentUpdates,
            'telecallingStats' => $telecallingStats,
            'extraShortcuts'   => $extraShortcuts,
        ]);
    }
}
