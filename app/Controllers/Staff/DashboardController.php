<?php

namespace App\Controllers\Staff;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function index()
    {
        $uid   = $this->currentUserId();
        $db    = $this->db;
        $now   = date('Y-m-d H:i:s');
        $today = date('Y-m-d');
        $ym    = date('Y-m');

        // 1. Core KPIs strictly scoped to this staff member from MySQL
        $myProperties = $db->table('properties')->where('deleted_at', null)
            ->groupStart()->where('assigned_staff_id', $uid)->orWhere('created_by', $uid)->groupEnd()
            ->countAllResults();
        $myCustomers = $db->table('customers')->where(['assigned_staff_id' => $uid, 'deleted_at' => null])->countAllResults();
        $totalAssignedLeads = $db->table('leads')
            ->groupStart()->where('assigned_staff_id', $uid)->orWhere('assigned_telecaller_id', $uid)->groupEnd()
            ->countAllResults();
        $myActiveLeads = $db->table('leads')->where('status', 'Active')
            ->groupStart()->where('assigned_staff_id', $uid)->orWhere('assigned_telecaller_id', $uid)->groupEnd()
            ->countAllResults();
        $myDeals = $db->table('deals')->where('assigned_staff_id', $uid)->countAllResults();

        $allMyTasks = $db->table('tasks t')
            ->select('t.*, p.property_code, ab.full_name as assigned_by_name')
            ->join('properties p', 'p.id = t.property_id', 'left')
            ->join('users ab', 'ab.id = t.assigned_by', 'left')
            ->where('t.assigned_to', $uid)
            ->orderBy('t.deadline', 'ASC')
            ->get()->getResultArray();

        $totalTasks     = count($allMyTasks);
        $completedTasks = 0;
        $overdueTasks   = 0;
        $pendingTasks   = 0;
        $upcomingTasks  = 0;
        $tasksDueToday  = 0;
        $tasks          = [];

        foreach ($allMyTasks as &$tk) {
            $isOverdue = ($tk['status'] !== 'Completed') && (in_array($tk['status'], ['Overdue', 'Escalated'], true) || strtotime($tk['deadline']) < time());
            $tk['is_overdue'] = $isOverdue;
            $tk['bucket'] = $tk['status'] === 'Completed'
                ? 'completed'
                : ($isOverdue ? 'overdue' : (strtotime($tk['deadline']) > strtotime($today . ' 23:59:59') ? 'upcoming' : 'pending'));

            if ($tk['status'] === 'Completed') {
                $completedTasks++;
            } else {
                $tasks[] = $tk;
                if ($isOverdue) {
                    $overdueTasks++;
                } elseif ($tk['bucket'] === 'upcoming') {
                    $upcomingTasks++;
                } else {
                    $pendingTasks++;
                }
                if (str_starts_with((string) $tk['deadline'], $today)) {
                    $tasksDueToday++;
                }
            }
        }
        unset($tk);
        $completionRate = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 100;

        // Properties scoped to this staff
        $properties = $db->table('properties p')
            ->select('p.*, l.name as location_name, cu.full_name as created_by_name')
            ->join('locations l', 'l.id = p.location_id', 'left')
            ->join('users cu', 'cu.id = p.created_by', 'left')
            ->where('p.deleted_at', null)
            ->groupStart()->where('p.assigned_staff_id', $uid)->orWhere('p.created_by', $uid)->groupEnd()
            ->orderBy('p.id', 'DESC')->limit(8)->get()->getResultArray();

        $visitProperties = $db->table('properties')
            ->select('id, property_code, title')
            ->where('deleted_at', null)
            ->whereIn('status', ['Available', 'Reserved'])
            ->orderBy('id', 'DESC')->get()->getResultArray();

        // 2. Assigned Leads + Follow-ups
        $leads = $db->table('leads l')
            ->select('l.*, s.name as stage_name, s.color as stage_color, p.property_code')
            ->join('inquiry_stages s', 's.id = l.stage_id', 'left')
            ->join('properties p', 'p.id = l.preferred_property_id', 'left')
            ->groupStart()->where('l.assigned_staff_id', $uid)->orWhere('l.assigned_telecaller_id', $uid)->groupEnd()
            ->orderBy('l.id', 'DESC')->limit(12)->get()->getResultArray();

        $followups = $db->table('followups f')
            ->select('f.*, l.lead_code, l.customer_name, l.mobile')
            ->join('leads l', 'l.id = f.lead_id')
            ->where('f.user_id', $uid)
            ->where('f.status', 'Pending')
            ->orderBy('f.scheduled_at', 'ASC')->limit(8)->get()->getResultArray();

        $dealsList = $db->table('deals d')
            ->select('d.*, p.property_code, p.title as property_title, c.full_name as customer_name')
            ->join('properties p', 'p.id = d.property_id', 'left')
            ->join('customers c', 'c.id = d.customer_id', 'left')
            ->where('d.assigned_staff_id', $uid)
            ->orderBy('d.id', 'DESC')->limit(6)->get()->getResultArray();

        // 3. Notifications (categorized + read/unread history) & Admin Announcements
        $notifications = $db->table('notifications')
            ->where('user_id', $uid)
            ->orderBy('id', 'DESC')->limit(20)->get()->getResultArray();
        $unreadNotifCount = count(array_filter($notifications, fn($n) => (int) $n['is_read'] === 0));

        $announcements = $db->table('staff_announcements sa')
            ->select('sa.*, u.full_name as sender_name')
            ->join('users u', 'u.id = sa.created_by', 'left')
            ->groupStart()->where('sa.target_user_id', $uid)->orWhere('sa.target_user_id', null)->groupEnd()
            ->orderBy('sa.id', 'DESC')->limit(6)->get()->getResultArray();

        $recentUpdates = $db->table('task_updates tu')
            ->select('tu.*, t.task_code, t.title as task_title')
            ->join('tasks t', 't.id = tu.task_id')
            ->where('tu.user_id', $uid)
            ->orderBy('tu.id', 'DESC')->limit(8)->get()->getResultArray();

        // 4. Staff Performance (verified MySQL + DB-driven monthly targets)
        $callsMade          = $db->table('call_logs')->where('telecaller_id', $uid)->countAllResults();
        $callsThisMonth     = $db->table('call_logs')->where('telecaller_id', $uid)->like('called_at', $ym, 'after')->countAllResults();
        $callsToday         = $db->table('call_logs')->where('telecaller_id', $uid)->like('called_at', $today, 'after')->countAllResults();
        $followupsDone      = $db->table('followups')->where(['user_id' => $uid, 'status' => 'Completed'])->countAllResults();
        $followupsMonth     = $db->table('followups')->where(['user_id' => $uid, 'status' => 'Completed'])->like('completed_at', $ym, 'after')->countAllResults();
        $followupsToday     = $db->table('followups')->where(['user_id' => $uid, 'status' => 'Pending'])->like('scheduled_at', $today, 'after')->countAllResults();
        $visitsConducted    = $db->table('site_visits')->where(['staff_id' => $uid, 'status' => 'Completed'])->countAllResults();
        $visitsScheduled    = $db->table('site_visits')->where(['staff_id' => $uid, 'status' => 'Scheduled'])->countAllResults();
        $visitsToday        = $db->table('site_visits')->where(['staff_id' => $uid, 'status' => 'Scheduled'])->like('scheduled_at', $today, 'after')->countAllResults();
        $dealsClosed        = $db->table('deals')->where('assigned_staff_id', $uid)->whereIn('stage', ['Deal Successful', 'Successful'])->countAllResults();
        $dealsClosedMonth   = $db->table('deals')->where('assigned_staff_id', $uid)->whereIn('stage', ['Deal Successful', 'Successful'])->like('closure_date', $ym, 'after')->countAllResults();
        $myConversions      = $db->table('leads')->where('status', 'Converted')
            ->groupStart()->where('assigned_staff_id', $uid)->orWhere('assigned_telecaller_id', $uid)->groupEnd()
            ->countAllResults();
        $conversionRate     = $totalAssignedLeads > 0 ? round(($myConversions / $totalAssignedLeads) * 100, 1) : 0.0;

        $targetDeals        = max(1, (int) get_setting('staff_monthly_deals_target', 3));
        $targetCalls        = max(1, (int) get_setting('staff_monthly_calls_target', 30));
        $achievedActivities = $callsThisMonth + $followupsMonth;
        $dealsTargetPct     = min(100, round(($dealsClosedMonth / $targetDeals) * 100));
        $callsTargetPct     = min(100, round(($achievedActivities / $targetCalls) * 100));

        // 5. AI Assistance (Rule-Based Live MySQL Insights — truthful, zero fabrication)
        $aiFollowups = [];
        $aiPriorities = [];
        $inactivityHrs = (int) get_setting('lead_inactivity_hours', 48);
        $staleCutoff   = strtotime("-{$inactivityHrs} hours");
        foreach ($leads as $ld) {
            if ($ld['status'] !== 'Active') {
                continue;
            }
            $nextAt = ! empty($ld['next_followup_at']) ? strtotime($ld['next_followup_at']) : null;
            if ($nextAt && $nextAt < time()) {
                $aiFollowups[] = [
                    'lead_id' => $ld['id'],
                    'title'   => "{$ld['lead_code']} ({$ld['customer_name']})",
                    'reason'  => 'Scheduled follow-up is overdue (' . date('d M H:i', $nextAt) . ') — call immediately.',
                    'action'  => 'Call / Log Follow-up',
                ];
            } elseif (! $nextAt && strtotime((string) ($ld['updated_at'] ?? $ld['created_at'])) < $staleCutoff) {
                $aiFollowups[] = [
                    'lead_id' => $ld['id'],
                    'title'   => "{$ld['lead_code']} ({$ld['customer_name']})",
                    'reason'  => "No interaction logged in {$inactivityHrs}+ hours — schedule a callback.",
                    'action'  => 'Schedule Follow-up',
                ];
            } elseif ($ld['consent_status'] === 'Pending') {
                $aiFollowups[] = [
                    'lead_id' => $ld['id'],
                    'title'   => "{$ld['lead_code']} ({$ld['customer_name']})",
                    'reason'  => 'Customer consent still Pending — send consent invite via WhatsApp to unlock Opportunity stage.',
                    'action'  => 'Send WhatsApp / Consent',
                ];
            }

            if ($ld['priority'] !== 'Hot' && ($ld['consent_status'] === 'Confirmed' || (float) $ld['budget_max'] >= 20000000)) {
                $aiPriorities[] = [
                    'lead_id'     => $ld['id'],
                    'title'       => "{$ld['lead_code']} ({$ld['customer_name']})",
                    'recommended' => 'Hot',
                    'current'     => $ld['priority'],
                    'reason'      => $ld['consent_status'] === 'Confirmed'
                        ? 'Consent confirmed by customer — high readiness to close.'
                        : 'High budget (' . format_inr_short($ld['budget_max']) . ') — prioritize site visit.',
                ];
            } elseif ($ld['priority'] === 'Hot' && in_array($ld['stage_name'], ['New Lead', 'Contacted', 'Interested'], true)) {
                $aiPriorities[] = [
                    'lead_id'     => $ld['id'],
                    'title'       => "{$ld['lead_code']} ({$ld['customer_name']})",
                    'recommended' => 'Schedule Site Visit',
                    'current'     => 'Hot',
                    'reason'      => "Hot lead currently in '{$ld['stage_name']}' — push for Site Visit this week.",
                ];
            }
        }
        $aiMode = trim((string) get_setting('ai_api_key', '')) !== '' ? 'AI Connected' : 'Live DB Assistant';
        $aiDailySummary = [
            'mode'           => $aiMode,
            'tasks_overdue'  => $overdueTasks,
            'tasks_due_today'=> $tasksDueToday,
            'followups_today'=> $followupsToday,
            'visits_today'   => $visitsToday,
            'calls_today'    => $callsToday,
            'unread_alerts'  => $unreadNotifCount,
            'headline'       => $overdueTasks > 0
                ? "Priority focus: {$overdueTasks} overdue task(s) and " . count($aiFollowups) . ' lead follow-up(s) need attention today.'
                : "On track: {$pendingTasks} active task(s), {$followupsToday} follow-up(s) and {$visitsToday} site visit(s) scheduled today.",
        ];

        // Dedicated Telecalling Summary inside Staff Dashboard (only when authorized)
        $telecallingStats = null;
        if (has_permission('telecalling.view')) {
            $telecallingStats = [
                'daily_calls'         => $callsToday,
                'total_calls'         => $callsMade,
                'pending_callbacks'   => $db->table('call_logs')->where(['telecaller_id' => $uid, 'outcome' => 'Call Back'])->countAllResults() + $db->table('call_logs')->where(['telecaller_id' => $uid, 'outcome' => 'Call Back Later'])->countAllResults(),
                'successful_connects' => $db->table('call_logs')->where('telecaller_id', $uid)->whereIn('outcome', ['Interested', 'Site Visit Required', 'Converted'])->countAllResults(),
                'conversions'         => $db->table('call_logs')->where(['telecaller_id' => $uid, 'outcome' => 'Converted'])->countAllResults(),
                'overdue_followups'   => $db->table('leads')->where('assigned_telecaller_id', $uid)->where('next_followup_at <', $now)->where('status', 'Active')->countAllResults(),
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
            'counts'           => [
                'myProperties'     => $myProperties,
                'myCustomers'      => $myCustomers,
                'myLeads'          => $myActiveLeads,
                'totalLeads'       => $totalAssignedLeads,
                'myDeals'          => $myDeals,
                'dealsClosed'      => $dealsClosed,
                'dealsClosedMonth' => $dealsClosedMonth,
                'totalTasks'       => $totalTasks,
                'completedTasks'   => $completedTasks,
                'pendingTasks'     => $pendingTasks,
                'upcomingTasks'    => $upcomingTasks,
                'overdueTasks'     => $overdueTasks,
                'completionRate'   => $completionRate,
                'callsMade'        => $callsMade,
                'callsThisMonth'   => $callsThisMonth,
                'followupsDone'    => $followupsDone,
                'followupsMonth'   => $followupsMonth,
                'visitsConducted'  => $visitsConducted,
                'visitsScheduled'  => $visitsScheduled,
                'myConversions'    => $myConversions,
                'conversionRate'   => $conversionRate,
                'targetDeals'      => $targetDeals,
                'targetCalls'      => $targetCalls,
                'achievedCalls'    => $achievedActivities,
                'dealsTargetPct'   => $dealsTargetPct,
                'callsTargetPct'   => $callsTargetPct,
                'unreadNotifs'     => $unreadNotifCount,
            ],
            'properties'       => $properties,
            'visitProperties'  => $visitProperties,
            'leads'            => $leads,
            'stages'           => $db->table('inquiry_stages')->where('is_active', 1)->orderBy('sort_order')->get()->getResultArray(),
            'dealsList'        => $dealsList,
            'tasks'            => $tasks,
            'allMyTasks'       => $allMyTasks,
            'followups'        => $followups,
            'notifications'    => $notifications,
            'announcements'    => $announcements,
            'recentUpdates'    => $recentUpdates,
            'colleagues'       => $db->table('users u')->select('u.id, u.full_name')->join('roles r', 'r.id = u.role_id')->whereIn('r.slug', ['staff', 'telecaller', 'operations'])->where('u.id !=', $uid)->where('u.is_active', 1)->get()->getResultArray(),
            'aiFollowups'      => array_slice($aiFollowups, 0, 5),
            'aiPriorities'     => array_slice($aiPriorities, 0, 5),
            'aiDailySummary'   => $aiDailySummary,
            'telecallingStats' => $telecallingStats,
            'extraShortcuts'   => $extraShortcuts,
        ]);
    }
}
